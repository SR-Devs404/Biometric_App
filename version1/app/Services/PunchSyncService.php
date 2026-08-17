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

    // 1. Anchors processing timezone strictly to Indian Server Time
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

    // Fetch tracking endpoints natively in IST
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

                    if (($offset + $returnedCount) < $totalMatches && $returnedCount > 0) {
                        $offset += $returnedCount; 
                    } else {
                        $hasMoreEventsForThisChunk = false; 
                    }
                } else {
                    $hasMoreEventsForThisChunk = false;
                }

            } catch (\Throwable $e) {

                Log::warning('HIKVISION CHUNK DROPPED', [
                    'device_id' => $device->id,
                    'error'     => $e->getMessage(),
                ]);

                $failed++;

                if (
                    str_contains($e->getMessage(), 'cURL Error Code: 7') ||
                    str_contains($e->getMessage(), 'Could not connect')
                ) {
                    break 2; 
                }

                $hasMoreEventsForThisChunk = false;
            }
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

    // FIXED: Closed out incomplete syntax return structural dictionary context safely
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
         * FIXED: Closed brackets with explicit Hikvision Minor IDs
         */
        /*
 * 1. VALIDATION CHECKS
 * FIXED: Uses an explicit string match to bypass empty array formatting syntax crashes.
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
         * UPDATED: Uses flexible fallback parsing to prevent crashes from shifting time layouts
         */
        try {
            $punchCarbon = Carbon::parse($event['time'])->setTimezone('Asia/Kolkata');
        } catch (\Throwable $e) {
            // Safe fallback layout if string conversion fails
            $punchCarbon = Carbon::createFromFormat('Y-m-d H:i:s', $event['time'], 'Asia/Kolkata');
        }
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
            $dateStart = $punchCarbon->copy()->startOfDay()->toDateTimeString();
            $dateEnd   = $punchCarbon->copy()->endOfDay()->toDateTimeString();

            $lastPunchToday = DB::table('punches')
                ->where('employee_id', (int) $employee->id)
                ->whereBetween('punch_date', [$dateStart, $dateEnd])
                ->orderByDesc('punch_date')
                ->first();

            if ($lastPunchToday) {
                $directionType = ((int) $lastPunchToday->c1 === 1) ? 0 : 1;
                $directionStr  = ($directionType === 1) ? 'In' : 'Out';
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
        // CRITICAL DEBUG: Directly captures why MySQL rejected the insert command
        Log::error('CRITICAL DATABASE INSERTION REJECTION DETECTED', [
            'device_id'    => $device->id,
            'employee'     => $event['employeeNoString'] ?? 'NULL',
            'error_string' => $e->getMessage(), // Displays the missing column name
            'file_origin'  => $e->getFile(),
            'line_number'  => $e->getLine()
        ]);
        return 'failed';
    }

}


  
}
