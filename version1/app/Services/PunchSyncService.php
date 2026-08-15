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
     * Synchronize Hikvision punches.
     *
     * IMPORTANT:
     * - Uses Hikvision attendance/event hardware status attributes when available.
     * - Falls back to a clean daily sequence validation check only when unprovided.
     */
   public function sync(Device $device, bool $forceManualOverride = false)
{
    $hikvision = new HikvisionService($device);

    $inserted  = 0;
    $duplicate = 0;
    $failed    = 0;

    // 1. DYNAMIC TIMEZONES: Always anchors local processing to Indian Server Time
    $indianTimezone = new \DateTimeZone('Asia/Kolkata');    
    
    // Dynamically reads the specific hardware timezone from your database column
    // Falls back safely to Asia/Kolkata if the field is blank or unconfigured
    $deviceTimezoneStr = $device->timezone ?? 'Asia/Kolkata';
    $deviceTimezone    = new \DateTimeZone($deviceTimezoneStr);  

    // 2. Fetch tracking endpoints natively in IST
    $startWindow = $this->calculateSyncStartWindow($device->id)->setTimezone($indianTimezone);
    $endTarget   = Carbon::now($indianTimezone);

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
             * Hikvision device timezone is explicitly tracked via +05:30 parameters.
             */
            $startWindowDevice = $startWindow->copy()->setTimezone($deviceTimezone);
            $chunkEndDevice    = $chunkEnd->copy()->setTimezone($deviceTimezone);

            $startTimeStr = $startWindowDevice->format('Y-m-d\TH:i:sP');
            $endTimeStr   = $chunkEndDevice->format('Y-m-d\TH:i:sP');

            Log::info('PROCESSING LIGHTWEIGHT TIME CHUNK BLOCK', [
                'startTime' => $startTimeStr,
                'endTime'   => $endTimeStr,
            ]);

            // =================================================================
            // HIGH-SPEED INTERNAL PAGINATION LOOP
            // =================================================================
            $offset = 0;
            $limit  = 30;
            $hasMoreEventsForThisChunk = true;

            while ($hasMoreEventsForThisChunk) {
                try {

                    if ($forceManualOverride) {
                        Cache::forget("hikvision-lock:{$device->device_ip}:{$device->port}");
                    }

                    // Pass the moving offset down to cURL handler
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

                        /*
                         * If the device states there are more total matches left than 
                         * what we have downloaded so far on this page, shift pointer forward.
                         */
                        if (($offset + $returnedCount) < $totalMatches && $returnedCount > 0) {
                            $offset += $returnedCount; // e.g., next pass checks offset 30, then 60...
                        } else {
                            $hasMoreEventsForThisChunk = false; // Buffer safely drained
                        }
                    } else {
                        // No info list array returned means this 30-min block contains 0 logs
                        $hasMoreEventsForThisChunk = false;
                    }

                } catch (\Throwable $e) {

                    Log::warning('HIKVISION CHUNK DROPPED', [
                        'device_id' => $device->id,
                        'error'     => $e->getMessage(),
                    ]);

                    $failed++;

                    /*
                     * If the hardware terminal drops hard offline (cURL 7), 
                     * terminate both loops cleanly to protect system queues.
                     */
                    if (
                        str_contains($e->getMessage(), 'cURL Error Code: 7') ||
                        str_contains($e->getMessage(), 'Could not connect')
                    ) {
                        break 2; 
                    }

                    // For cURL 28 timeouts on empty blocks, exit inner loop and advance time
                    $hasMoreEventsForThisChunk = false;
                }
                       // ... [This is the end of your inner pagination while loop code block] ...
            }

            /*
             * SUCCESS CRITICAL RECONSTRUCTION:
             * You must explicitly assign the advanced pointer back to $startWindow.
             * This prevents the tracking engine from dropping historical blocks.
             */
            $startWindow = $startWindow->addMinutes(30);

            /*
             * Small pacing delay to avoid triggering the branch router's flood shields.
             */
            sleep(2);
        } // <--- This closes your main "while ($startWindow->lt($endTarget))" loop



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
             * FIXED CHRONOLOGICAL SORT ENGINE
             * Sorts events chronologically by absolute timestamp. If two punches land inside 
             * the exact same second, it relies on sequential hardware serial numbers as a tie-breaker.
             */
            usort($downloadedEvents, function ($a, $b) {
                $timeA = isset($a['time']) ? strtotime($a['time']) : 0;
                $timeB = isset($b['time']) ? strtotime($b['time']) : 0;

                if ($timeA === $timeB) {
                    $serialA = $a['serialNo'] ?? 0;
                    $serialB = $b['serialNo'] ?? 0;
                    return $serialA <=> $serialB;
                }

                return $timeA <=> $timeB;
            });

            foreach ($downloadedEvents as $event) {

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
         * Force the tracking bounds back by 6 hours to find records that 
         * were previously dropped or skipped due to the pointer assignment issue.
         */
        return Carbon::parse($lastPunch->punch_date, $indianTimezone)->subHours(6);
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
         */
        if (!isset($event['minor']) || (int) $event['minor'] !== 75) {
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
         * Automatically converts the incoming string format into a database-safe string
         */
        $punchCarbon  = Carbon::parse($event['time'])->setTimezone('Asia/Kolkata');
        $dbFormatTime = $punchCarbon->toDateTimeString(); 

        /*
         * 5. SAFE ATTENDANCE DIRECTION CLASSIFIER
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
            // Check the last punch recorded today to alternate In/Out safely
            $lastPunchToday = DB::table('punches')
                ->where('employee_id', (int) $employee->id)
                ->whereDate('punch_date', $punchCarbon->toDateString())
                ->orderByDesc('punch_date')
                ->first();

            if ($lastPunchToday) {
                $directionType = ((int) $lastPunchToday->c1 === 1) ? 0 : 1;
                $directionStr  = ($directionType === 1) ? 'In' : 'Out';
            }
        }

        /*
         * 6. RAW DATABASE INSERT STATEMENT
         * Matches your exact structural database architecture layout rules.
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
            'remarks'       => 'Synced via Hikvision Chrono Pipeline',
            'created_at'    => Carbon::now('Asia/Kolkata'),
            'updated_at'    => null,
            'c1'            => (int) $directionType,
            'c2'            => (string) $directionStr, // Forces a string fallback value to pass NOT NULL rules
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
            'updated_at'      => now()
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
                app(AttendanceService::class)->updateAttendanceAfterPunch($employee, $dbFormatTime);
            } catch (\Throwable $attEx) {
                Log::error('Attendance Calculation Hook Failed but punch was saved', [
                    'error' => $attEx->getMessage()
                ]);
            }
        }

        return 'inserted';

    } catch (\Throwable $e) {
        Log::error('Punch DB Insertion Exception Fired', [
            'device_id' => $device->id,
            'employee'  => $event['employeeNoString'] ?? null,
            'serialNo'  => $event['serialNo'] ?? null,
            'message'   => $e->getMessage(),
            'file'      => $e->getFile(),
            'line'      => $e->getLine(),
        ]);
        return 'failed';
    }
}

  
}
