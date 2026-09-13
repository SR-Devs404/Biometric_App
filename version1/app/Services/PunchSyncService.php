<?php

namespace App\Services;

use App\Models\Device;
use App\Models\Employee;
use App\Models\Punch;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PunchSyncService
{
    /**
     * How many hours back we look on resume, to catch punches that
     * arrived late or were missed on the previous run.
     */
    private const RESUME_OVERLAP_HOURS = 6;

    /**
     * Max time gap (in hours) allowed between two punches for us to
     * treat them as an In/Out pair when the device doesn't tell us
     * the direction directly. Should be longer than your longest
     * shift (night shift here is 12h) plus a grace buffer.
     */
    private const MAX_TOGGLE_GAP_HOURS = 20;

    /**
     * How many times to retry a single time-chunk after a connection
     * error before giving up on that chunk (not the whole sync).
     */
    private const MAX_CHUNK_RETRIES = 3;

    /**
     * Seconds to wait between retries of a failed chunk.
     */
    private const RETRY_BACKOFF_SECONDS = 5;

    /**
     * Synchronize Hikvision punches.
     *
     * IMPORTANT:
     * - Uses Hikvision attendance/event hardware status attributes when available.
     * - Falls back to a clean daily sequence validation check only when unprovided.
     */
    public function sync(Device $device, bool $forceManualOverride = false)
    {
        $indianTimezone = new \DateTimeZone('Asia/Kolkata');
        $startWindow    = $this->calculateSyncStartWindow($device->id)->setTimezone($indianTimezone);
        $endTarget      = Carbon::now($indianTimezone);

        return $this->runSync($device, $startWindow, $endTarget, $forceManualOverride);
    }

    /**
     * Manually (re)synchronize an explicit time range. Use this to backfill
     * a window that was missed (e.g. device/network was down and the
     * automatic resume point already moved past it).
     *
     * Example:
     *   app(PunchSyncService::class)->syncRange(
     *       $device,
     *       Carbon::parse('2026-09-10 00:00:00', 'Asia/Kolkata'),
     *       Carbon::parse('2026-09-11 00:00:00', 'Asia/Kolkata')
     *   );
     *
     * Safe to re-run: duplicate punches are skipped via the existing
     * device_id + auid uniqueness check.
     */
    public function syncRange(Device $device, Carbon $from, Carbon $to, bool $forceManualOverride = false)
    {
        $indianTimezone = new \DateTimeZone('Asia/Kolkata');
        $startWindow    = $from->copy()->setTimezone($indianTimezone);
        $endTarget      = $to->copy()->setTimezone($indianTimezone);

        return $this->runSync($device, $startWindow, $endTarget, $forceManualOverride);
    }

    /**
     * Shared sync engine used by both sync() and syncRange().
     */
    private function runSync(Device $device, Carbon $startWindow, Carbon $endTarget, bool $forceManualOverride): array
    {
        $hikvision = new HikvisionService($device);

        $inserted  = 0;
        $duplicate = 0;
        $failed    = 0;

        $indianTimezone = new \DateTimeZone('Asia/Kolkata');

        // Dynamically reads the specific hardware timezone from your database column
        $deviceTimezoneStr = $device->timezone ?? 'Asia/Kolkata';

        // Normalizes common Hikvision web UI strings like "GMT+08:00" to valid PHP formats if found
        if (str_contains($deviceTimezoneStr, 'GMT+')) {
            $deviceTimezoneStr = str_replace('GMT+', 'Etc/GMT-', $deviceTimezoneStr);
        } elseif (str_contains($deviceTimezoneStr, 'GMT-')) {
            $deviceTimezoneStr = str_replace('GMT-', 'Etc/GMT+', $deviceTimezoneStr);
        }

        $deviceTimezone = new \DateTimeZone($deviceTimezoneStr);

        $downloadedEvents = [];

        Log::info('HIKVISION CHUNKED DOWNLOAD INITIATED', [
            'device_id' => $device->id,
            'from'      => $startWindow->toIso8601String(),
            'to'        => $endTarget->toIso8601String(),
        ]);

        while ($startWindow->lt($endTarget)) {

            $chunkEnd = $startWindow->copy()->addMinutes(30);

            if ($chunkEnd->gt($endTarget)) {
                $chunkEnd = $endTarget->copy();
            }

            /*
             * FIXED TIMEZONE SHIFT:
             * We create a fresh date instance using the raw numeric clock values from
             * your Indian server time, but assign the device's timezone directly to it.
             * This ensures a 9:00 AM window searches for 9:00 AM on the device clock.
             */
            $startWindowDevice = new Carbon($startWindow->format('Y-m-d H:i:s'), $deviceTimezone);
            $chunkEndDevice    = new Carbon($chunkEnd->format('Y-m-d H:i:s'), $deviceTimezone);

            // Appends the explicit ISO offset suffix to satisfy older firmware validation rules
            $startTimeStr = $startWindowDevice->format('Y-m-d\TH:i:s') . $startWindowDevice->format('P');
            $endTimeStr   = $chunkEndDevice->format('Y-m-d\TH:i:s') . $chunkEndDevice->format('P');

            Log::info('PROCESSING LIGHTWEIGHT TIME CHUNK BLOCK', [
                'startTime' => $startTimeStr,
                'endTime'   => $endTimeStr,
            ]);

            $chunkSucceeded = $this->downloadChunk(
                $hikvision,
                $device,
                $startTimeStr,
                $endTimeStr,
                $forceManualOverride,
                $downloadedEvents,
                $failed
            );

            // Advance the checkpoint regardless of whether the chunk had
            // events, so a later run can tell "we checked this window and
            // it was empty" apart from "we never got to this window".
            $this->recordCheckpoint($device, $chunkEnd);

            if (!$chunkSucceeded) {
                Log::error('HIKVISION CHUNK PERMANENTLY FAILED AFTER RETRIES', [
                    'device_id' => $device->id,
                    'startTime' => $startTimeStr,
                    'endTime'   => $endTimeStr,
                ]);
                // NOTE: we no longer abort the whole sync run here.
                // We log the failure and move on to the next chunk so a
                // single bad window (or a brief network blip) can't wipe
                // out every chunk after it.
            }

            $startWindow = $startWindow->addMinutes(30);
            sleep(2);
        }

        /*
         * -------------------------------------------------------------
         * PASS 2: OFFLINE SERVER MEMORY PROCESSING ENGINE
         * -------------------------------------------------------------
         */
        if (!empty($downloadedEvents)) {

            Log::info('PROCESSING DOWNLOADED RECORDS IN SERVER MEMORY', [
                'count' => count($downloadedEvents),
            ]);

            /*
             * CHRONOLOGICAL SORT ENGINE WITH TIMEZONE CONTEXT
             */
            usort($downloadedEvents, function ($a, $b) use ($deviceTimezone) {
                $timeA = 0;
                $timeB = 0;

                if (isset($a['time'])) {
                    try {
                        $dtA = new \DateTime($a['time'], $deviceTimezone);
                        $timeA = $dtA->getTimestamp();
                    } catch (\Throwable $e) {}
                }

                if (isset($b['time'])) {
                    try {
                        $dtB = new \DateTime($b['time'], $deviceTimezone);
                        $timeB = $dtB->getTimestamp();
                    } catch (\Throwable $e) {}
                }

                if ($timeA === $timeB) {
                    $serialA = $a['serialNo'] ?? 0;
                    $serialB = $b['serialNo'] ?? 0;
                    return $serialA <=> $serialB;
                }

                return $timeA <=> $timeB;
            });

            foreach ($downloadedEvents as $event) {

                // =============================================================
                // DYNAMIC TIMESTAMPS NORMALIZATION (CONVERT DEVICE TIME TO IST)
                // =============================================================
                if (isset($event['time'])) {
                    try {
                        // 1. Read raw text payload explicitly matching Device Local Time
                        $punchDateTime = new \DateTime($event['time'], $deviceTimezone);

                        // 2. Shift timezone coordinates to Indian Server Time (Asia/Kolkata)
                        $punchDateTime->setTimezone($indianTimezone);

                        // 3. Overwrite the string back into the loop array memory space
                        $event['time'] = $punchDateTime->format('Y-m-d H:i:s');

                    } catch (\Throwable $e) {
                        Log::error('CRITICAL PUNCH TIME PARSE ERROR', [
                            'device_id' => $device->id,
                            'raw_time'  => $event['time'] ?? 'NULL',
                            'error'     => $e->getMessage()
                        ]);
                    }
                }

                $result = $this->processDevicePunch($device, $event);

                if ($result === 'inserted') {
                    $inserted++;
                } elseif ($result === 'duplicate') {
                    $duplicate++;
                } elseif ($result === 'skipped') {
                    continue;
                } else {
                    $failed++;
                }
            }
        }

        Log::info('Punch Sync Session Finished', [
            'device_id' => $device->id,
            'inserted'  => $inserted,
            'duplicate' => $duplicate,
            'failed'    => $failed,
        ]);

        return [
            'success'   => true,
            'inserted'  => $inserted,
            'duplicate' => $duplicate,
            'failed'    => $failed,
        ];
    }

    /**
     * Download a single 30-minute chunk, retrying on connection errors
     * instead of killing the whole sync run. Appends events onto
     * $downloadedEvents by reference. Returns true if the chunk was
     * fully downloaded (even if empty), false if it never succeeded
     * after all retries.
     */
    private function downloadChunk(
        HikvisionService $hikvision,
        Device $device,
        string $startTimeStr,
        string $endTimeStr,
        bool $forceManualOverride,
        array &$downloadedEvents,
        int &$failed
    ): bool {
        $offset = 0;
        $limit  = 30;
        $hasMoreEventsForThisChunk = true;
        $attempt = 0;

        while ($hasMoreEventsForThisChunk) {
            try {

                if ($forceManualOverride) {
                    Cache::forget("hikvision-lock:{$device->device_ip}:{$device->port}");
                }

                $response = $hikvision->getPunches($offset, $limit, $startTimeStr, $endTimeStr);

                if (isset($response['AcsEvent']['InfoList']) && is_array($response['AcsEvent']['InfoList'])) {

                    $infoList = $response['AcsEvent']['InfoList'];

                    if (isset($infoList['major'])) {
                        $infoList = [$infoList];
                    }

                    $downloadedEvents = array_merge($downloadedEvents, $infoList);

                    $totalMatches  = $response['AcsEvent']['totalMatches'] ?? 0;
                    $returnedCount = count($infoList);

                    Log::info('HIKVISION CHUNK PAGE DOWNLOADED', [
                        'device_id'     => $device->id,
                        'offset'        => $offset,
                        'returned'      => $returnedCount,
                        'total_matches' => $totalMatches,
                    ]);

                    if (($offset + $returnedCount) < $totalMatches && $returnedCount > 0) {
                        $offset += $returnedCount;
                    } else {
                        $hasMoreEventsForThisChunk = false;
                    }
                } else {
                    $hasMoreEventsForThisChunk = false;
                }

                // Successful call — reset retry counter for the next page.
                $attempt = 0;

            } catch (\Throwable $e) {

                $isConnectionError =
                    str_contains($e->getMessage(), 'cURL Error Code: 7') ||
                    str_contains($e->getMessage(), 'Could not connect');

                if ($isConnectionError && $attempt < self::MAX_CHUNK_RETRIES) {
                    $attempt++;
                    Log::warning('HIKVISION CHUNK CONNECTION ERROR — RETRYING', [
                        'device_id' => $device->id,
                        'attempt'   => $attempt,
                        'error'     => $e->getMessage(),
                    ]);
                    sleep(self::RETRY_BACKOFF_SECONDS);
                    continue; // retry the same offset/page
                }

                Log::warning('HIKVISION CHUNK DROPPED', [
                    'device_id' => $device->id,
                    'error'     => $e->getMessage(),
                ]);

                $failed++;
                $hasMoreEventsForThisChunk = false;

                if ($isConnectionError) {
                    // Retries exhausted for this chunk — give up on THIS
                    // chunk only, not the whole sync run.
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Persist how far the sync has gotten, independent of whether any
     * punches were actually inserted. This lets us tell "we checked this
     * window and it was empty" apart from "we never got to this window
     * because of an error" — which the old resume logic (based purely on
     * the last inserted punch) couldn't distinguish.
     *
     * Falls back to cache-only storage if the devices table doesn't have
     * a last_synced_at column yet. For durability across cache flushes,
     * add a nullable `last_synced_at` timestamp column to `devices` and
     * this will use it automatically.
     */
    private function recordCheckpoint(Device $device, Carbon $upTo): void
    {
        Cache::put("hikvision-sync-checkpoint:{$device->id}", $upTo->toDateTimeString(), now()->addDays(7));

        if (in_array('last_synced_at', $device->getFillable(), true) || $device->offsetExists('last_synced_at')) {
            try {
                DB::table('devices')->where('id', $device->id)->update([
                    'last_synced_at' => $upTo->toDateTimeString(),
                ]);
            } catch (\Throwable $e) {
                // Column may not exist on this install — cache checkpoint above is sufficient fallback.
            }
        }
    }

    /**
     * Calculate where synchronization should start.
     */
    private function calculateSyncStartWindow(int $deviceId): Carbon
    {
        $indianTimezone = 'Asia/Kolkata';

        $lastPunch = Punch::where('device_id', $deviceId)
            ->orderByDesc('punch_date')
            ->first();

        if ($lastPunch) {
            /*
             * SAFETY WINDOW RECOVERY OVERRIDE:
             * Force the tracking bounds back by a few hours to find records
             * that were previously dropped or skipped due to the pointer
             * assignment issue.
             *
             * NOTE: this only protects against small gaps. If a whole day
             * of chunks failed outright (e.g. an extended outage), this
             * will NOT reach back far enough to recover it — use
             * syncRange() manually for that case.
             */
            return Carbon::parse($lastPunch->punch_date, $indianTimezone)
                ->subHours(self::RESUME_OVERLAP_HOURS);
        }

        return Carbon::now($indianTimezone)->startOfDay();
    }

    /**
     * Process one Hikvision event.
     */
    private function processDevicePunch(Device $device, array $event): string
    {
        try {
            /*
             * 1. VALIDATION CHECKS
             * Allows Face (75), Fingerprint (38), and Card (1).
             */
            $currentMinor = isset($event['minor']) ? (int)$event['minor'] : 0;

            if ($currentMinor !== 75 && $currentMinor !== 38 && $currentMinor !== 1) {
                Log::info('HIKVISION SKIPPED UNKNOWN MINOR EVENT TYPE', [
                    'device_id' => $device->id,
                    'minor'     => $currentMinor,
                    'employee'  => $event['employeeNoString'] ?? 'UNKNOWN'
                ]);
                return 'skipped';
            }

            if (empty($event['employeeNoString'])) {
                Log::warning('HIKVISION EVENT WITHOUT EMPLOYEE String ID', [
                    'device_id' => $device->id,
                    'event'     => $event,
                ]);
                return 'failed';
            }

            $employeeCode = trim($event['employeeNoString']);
            $serialNo     = $event['serialNo'] ?? null;

            if (!$serialNo) {
                Log::warning('HIKVISION EVENT WITHOUT SERIAL NUMBER', [
                    'device_id' => $device->id,
                    'employee'  => $employeeCode,
                    'event'     => $event,
                ]);
                return 'failed';
            }

            /*
             * 2. DUPLICATE CHECK BY UNIQUE INDEX COLUMN
             */
            $exists = DB::table('punches')
                ->where('device_id', (int) $device->id)
                ->where('auid', (int) $serialNo)
                ->exists();

            if ($exists) {
                return 'duplicate';
            }

            /*
             * 3. FIND OR AUTOMATICALLY CREATE PERSONNEL PROFILE
             */
            $employee = Employee::where('employee_code', $employeeCode)
                ->where('device_id', $device->id)
                ->first();

            if (!$employee) {
                $employee = Employee::create([
                    'employee_code' => $employeeCode,
                    'name'          => $event['name'] ?? $employeeCode,
                    'device_id'     => $device->id,
                    'status'        => 1,
                    'shift_id'      => 1,
                    'group_id'      => 1,
                    'department'    => 0,
                    'role_id'       => 0,
                ]);
            }

            /*
             * 4. TIME EXTRACTION
             * Uses flexible fallback parsing to prevent crashes from shifting time layouts
             */
            try {
                $punchCarbon = Carbon::parse($event['time'])->setTimezone('Asia/Kolkata');
            } catch (\Throwable $e) {
                $punchCarbon = Carbon::createFromFormat('Y-m-d H:i:s', $event['time'], 'Asia/Kolkata');
            }
            $dbFormatTime = $punchCarbon->toDateTimeString();

            /*
             * 5. SAFE ATTENDANCE DIRECTION CLASSIFIER
             *
             * FIXED: previously this looked for "last punch today" using
             * startOfDay()/endOfDay() of the CURRENT punch's calendar date.
             * That breaks any shift crossing midnight (e.g. 20:00-08:00
             * night shift): an 8 AM checkout would search only within
             * "today" and never find the In-punch dated the previous day,
             * so it always defaulted to "In".
             *
             * Now we simply find the employee's true last punch before
             * this one, with no calendar-day restriction, and toggle off
             * of that — with a sanity cutoff so a stale punch from many
             * days ago doesn't get toggled against by mistake.
             */
            $directionType = 1; // 1 = In (Default)
            $directionStr  = 'In';

            if (isset($event['attendanceStatus'])) {
                $hardwareStatus = strtolower($event['attendanceStatus']);
                if ($hardwareStatus === 'checkout' || $hardwareStatus === 'exit') {
                    $directionType = 0;
                    $directionStr  = 'Out';
                }
            } else {
                $lastPunch = DB::table('punches')
                    ->where('employee_id', (int) $employee->id)
                    ->where('punch_date', '<', $dbFormatTime)
                    ->orderByDesc('punch_date')
                    ->first();

                if ($lastPunch) {
                    $hoursSinceLast = $punchCarbon->diffInHours(
                        Carbon::parse($lastPunch->punch_date, 'Asia/Kolkata')
                    );

                    if ($hoursSinceLast <= self::MAX_TOGGLE_GAP_HOURS) {
                        $directionType = ((int) $lastPunch->c1 === 1) ? 0 : 1;
                        $directionStr  = ($directionType === 1) ? 'In' : 'Out';
                    }
                    // else: gap too large to safely toggle — treat as a fresh "In"
                }
            }

            /*
             * 6. RAW DATABASE INSERT STATEMENT
             */
            DB::table('punches')->insert([
                'device_id'     => (int) $device->id,
                'auid'          => (int) $serialNo,
                'serial_no'     => (int) $serialNo,
                'user_id'       => (int) $employee->id,
                'employee_code' => (string) $employeeCode,
                'employee_id'   => (int) $employee->id,
                'punch_date'    => $dbFormatTime,
                'status'        => 1,
                'punch'         => 1,
                'verify_mode'   => $event['currentVerifyMode'] ?? 'face',
                'punch_type'    => 'device',
                'remarks'       => 'Synced via Hikvision Unified Pipeline',
                'created_at'    => Carbon::now('Asia/Kolkata'),
                'updated_at'    => null,
                'c1'            => (int) $directionType,
                'c2'            => (string) $directionStr,
                'processed'     => 0,
                'shift_id'      => (int) ($employee->shift_id ?? 1),
                'group_id'      => (int) ($employee->group_id ?? 1)
            ]);

            /*
             * 7. UPDATE EMPLOYEES TIMELINE SUMMARY CARD
             */
            DB::table('employees')->where('id', $employee->id)->update([
                'last_punch'      => $dbFormatTime,
                'last_punch_type' => $directionType,
                'last_device_id'  => (int) $device->id,
                'updated_at'      => Carbon::now('Asia/Kolkata')
            ]);

            Log::info('Punch Inserted Successfully', [
                'device_id'  => $device->id,
                'employee'   => $employeeCode,
                'serialNo'   => $serialNo,
                'punch_date' => $dbFormatTime
            ]);

            /*
             * 8. AUTOMATIC SHIFT METRIC CALCULATIONS
             */
            if (class_exists(\App\Services\AttendanceService::class)) {
                try {
                    app(\App\Services\AttendanceService::class)->updateAttendanceAfterPunch($employee, $dbFormatTime);
                } catch (\Throwable $attEx) {
                    Log::error('Attendance Calculation Hook Failed but punch was saved', [
                        'error' => $attEx->getMessage()
                    ]);
                }
            }

            return 'inserted';

        } catch (\Throwable $e) {
            Log::error('CRITICAL DATABASE INSERTION REJECTION DETECTED', [
                'device_id'    => $device->id,
                'employee'     => $event['employeeNoString'] ?? 'NULL',
                'error_string' => $e->getMessage(),
                'file_origin'  => $e->getFile(),
                'line_number'  => $e->getLine()
            ]);
            return 'failed';
        }
    }
}
