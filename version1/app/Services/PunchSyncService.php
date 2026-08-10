<?php

namespace App\Services;

use App\Models\Device;
use App\Models\Employee;
use App\Models\Punch;
use App\Models\Shift;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Services\AttendanceService;
use Illuminate\Support\Facades\Log;

class PunchSyncService
{
    /**
 * File: app/Services/PunchSyncService.php
 * Function: sync(Device $device)
 *
 * Sync all attendance punches from one Hikvision device.
 */
public function sync(Device $device)
{
    $hikvision = new HikvisionService($device);

    $start = 0;
    $limit = 100;

    $inserted = 0;
    $duplicate = 0;
    $failed = 0;

    do {

        // Get last synced punch for this device
        $lastPunch = Punch::where('device_id', $device->id)
            ->orderByDesc('punch_date')
            ->first();

        $startTime = $lastPunch
            ? Carbon::parse($lastPunch->punch_date)
                ->addSecond()
                ->toIso8601String()
            : now()->startOfDay()->toIso8601String();

        $endTime = now()->toIso8601String();

        Log::info('HIKVISION PAGINATION REQUEST', [
            'device_id' => $device->id,
            'start' => $start,
            'limit' => $limit,
            'startTime' => $startTime,
            'endTime' => $endTime,
        ]);

        $response = $hikvision->getPunches(
            $start,
            $limit,
            $startTime,
            $endTime
        );

        $infoList = $response['AcsEvent']['InfoList'] ?? [];

        if (empty($infoList)) {

            Log::info('HIKVISION NO MORE PUNCHES', [
                'device_id' => $device->id,
                'start' => $start,
            ]);

            break;
        }

        $returnedCount = count($infoList);

        $totalMatches = $response['AcsEvent']['totalMatches'] ?? 0;

        $responseStatus = $response['AcsEvent']['responseStatusStrg'] ?? null;

        Log::info('HIKVISION PAGE RECEIVED', [
            'device_id' => $device->id,
            'start' => $start,
            'returnedCount' => $returnedCount,
            'totalMatches' => $totalMatches,
            'responseStatus' => $responseStatus,
        ]);

        foreach ($infoList as $event) {

            $result = $this->processDevicePunch(
                $device,
                $event
            );

            switch ($result) {

                case 'inserted':
                    $inserted++;
                    break;

                case 'duplicate':
                    $duplicate++;
                    break;

                default:
                    $failed++;
                    break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT
        |--------------------------------------------------------------------------
        | Move forward by the number of records actually returned.
        |
        | Example:
        | start = 0
        | returned = 30
        |
        | next start = 30
        |
        | Not 100.
        |--------------------------------------------------------------------------
        */

        $start += $returnedCount;

        Log::info('HIKVISION NEXT PAGE', [
            'device_id' => $device->id,
            'next_start' => $start,
            'totalMatches' => $totalMatches,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Safety check
        |--------------------------------------------------------------------------
        */

        if ($returnedCount === 0) {
            break;
        }

        if ($totalMatches > 0 && $start >= $totalMatches) {
            break;
        }

    } while ($responseStatus === 'MORE');


    Log::info('Punch Sync Summary', [
        'device' => $device->device_name,
        'device_id' => $device->id,
        'inserted' => $inserted,
        'duplicate' => $duplicate,
        'failed' => $failed,
    ]);


    return [
        'success' => true,
        'inserted' => $inserted,
        'duplicate' => $duplicate,
        'failed' => $failed,
    ];
}
    /**
     * Process one punch event
     */
   private function processDevicePunch(Device $device, array $event)
{
    try {

        Log::info('HIKVISION EVENT RECEIVED', [
            'device_id' => $device->id,
            'employee'  => $event['employeeNoString'] ?? null,
            'serialNo'  => $event['serialNo'] ?? null,
            'time'      => $event['time'] ?? null,
            'major'     => $event['major'] ?? null,
            'minor'     => $event['minor'] ?? null,
        ]);


        /*
        |--------------------------------------------------------------------------
        | 1. Validate minor
        |--------------------------------------------------------------------------
        */

        if (!isset($event['minor'])) {

            Log::warning('Skipped - Minor Missing', [
                'device_id' => $device->id,
                'event'     => $event,
            ]);

            return 'failed';
        }


        /*
        |--------------------------------------------------------------------------
        | 2. Only process minor 75
        |--------------------------------------------------------------------------
        |
        | Hikvision sends multiple events for one attendance action.
        | We currently process only minor = 75.
        |
        */

        if ((int) $event['minor'] !== 75) {

            Log::info('Skipped Hikvision Event', [
                'device_id' => $device->id,
                'minor'     => $event['minor'],
                'serialNo'  => $event['serialNo'] ?? null,
            ]);

            return 'failed';
        }


        /*
        |--------------------------------------------------------------------------
        | 3. Employee code must exist
        |--------------------------------------------------------------------------
        */

        if (empty($event['employeeNoString'])) {

            Log::warning('Skipped - Employee Code Missing', [
                'device_id' => $device->id,
                'serialNo'  => $event['serialNo'] ?? null,
                'event'     => $event,
            ]);

            return 'failed';
        }


        $employeeCode = trim($event['employeeNoString']);


        /*
        |--------------------------------------------------------------------------
        | 4. Find employee by BOTH employee code and device
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | CLC328 on Device A
        | CLC328 on Device B
        |
        | can represent different employees.
        |
        */

        $employee = Employee::where('employee_code', $employeeCode)
            ->where('device_id', $device->id)
            ->first();


        /*
        |--------------------------------------------------------------------------
        | 5. Employee not found
        |--------------------------------------------------------------------------
        */

        if (!$employee) {

            Log::warning('Employee Not Found', [
                'employee_code' => $employeeCode,
                'device_id'     => $device->id,
                'device_name'   => $device->device_name,
            ]);

            /*
             * For now create employee automatically.
             *
             * If you don't want automatic employee creation,
             * change this section later.
             */

            $employee = Employee::create([
                'employee_code' => $employeeCode,
                'name'          => $event['name'] ?? $employeeCode,
                'device_id'     => $device->id,

                'status'        => 1,
                'shift_id'      => 1,
                'group_id'      => 0,
                'department'    => 0,
                'role_id'       => 0,
            ]);


            Log::info('Default Employee Created', [
                'employee_id'   => $employee->id,
                'employee_code' => $employee->employee_code,
                'device_id'     => $employee->device_id,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 6. Check duplicate using device + serial number
        |--------------------------------------------------------------------------
        */

        if (empty($event['serialNo'])) {

            Log::warning('Skipped - Serial Number Missing', [
                'device_id' => $device->id,
                'employee'  => $employeeCode,
            ]);

            return 'failed';
        }


        $exists = Punch::where('device_id', $device->id)
            ->where('auid', $event['serialNo'])
            ->exists();


        if ($exists) {

            Log::info('Duplicate Punch', [
                'device_id' => $device->id,
                'employee'  => $employeeCode,
                'serialNo'  => $event['serialNo'],
            ]);

            return 'duplicate';
        }


        /*
        |--------------------------------------------------------------------------
        | 7. Save punch
        |--------------------------------------------------------------------------
        */

        $this->savePunch(
            $device,
            $employee,
            $event
        );


        Log::info('Punch Inserted Successfully', [
            'device_id' => $device->id,
            'employee'  => $employeeCode,
            'serialNo'  => $event['serialNo'],
        ]);


        return 'inserted';


    } catch (\Throwable $e) {

        Log::error('Punch Sync Error', [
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
    /**
     * Step 3 only
     * Prepare punch data
     * Step 4 will contain attendance calculation
     */
  private function savePunch(
    Device $device,
    Employee $employee,
    array $event
) {
    Log::info('Saving Punch', [
        'device_id' => $device->id,
        'employee'  => $employee->employee_code,
        'serialNo'  => $event['serialNo'],
        'time'      => $event['time'],
    ]);


    /*
    |--------------------------------------------------------------------------
    | 1. Convert Hikvision time to India timezone
    |--------------------------------------------------------------------------
    */

    $punchTime = Carbon::parse($event['time'])
        ->setTimezone('Asia/Kolkata');


    /*
    |--------------------------------------------------------------------------
    | 2. Find last punch for THIS employee + THIS device + THIS date
    |--------------------------------------------------------------------------
    |
    | Device filter is important because the same employee code
    | can exist on different devices.
    |
    */

    $lastPunch = Punch::where('device_id', $device->id)
        ->where('employee_id', $employee->id)
        ->whereDate('punch_date', $punchTime->toDateString())
        ->orderByDesc('punch_date')
        ->first();


    /*
    |--------------------------------------------------------------------------
    | 3. Determine IN / OUT
    |--------------------------------------------------------------------------
    */

    if (!$lastPunch) {

        $c1 = 1;
        $c2 = 'In';

    } else {

        if ($lastPunch->c2 === 'In') {

            $c1 = 0;
            $c2 = 'Out';

        } else {

            $c1 = 1;
            $c2 = 'In';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | 4. Create punch
    |--------------------------------------------------------------------------
    */

    $newPunch = Punch::create([

        'device_id'     => $device->id,

        'auid'          => $event['serialNo'],
        'serial_no'     => $event['serialNo'],

        'user_id'       => $employee->id,
        'employee_id'   => $employee->id,

        'employee_code' => $employee->employee_code,

        'shift_id'      => $employee->shift_id ?? 0,
        'group_id'      => $employee->group_id ?? 0,

        'punch_date'    => $punchTime,

        'status'        => 1,
        'punch'         => 1,

        'c1'            => $c1,
        'c2'            => $c2,

        'punch_type'    => 'device',
        'processed'     => 0,
    ]);


    /*
    |--------------------------------------------------------------------------
    | 5. Update attendance immediately
    |--------------------------------------------------------------------------
    */

    app(AttendanceService::class)
        ->updateAttendanceAfterPunch(
            $employee,
            $punchTime
        );


    /*
    |--------------------------------------------------------------------------
    | 6. Log
    |--------------------------------------------------------------------------
    */

    Log::info('Punch Saved', [

        'punch_id'      => $newPunch->id,

        'device_id'     => $device->id,

        'employee_id'   => $employee->id,

        'employee_code' => $employee->employee_code,

        'punch_time'    => $punchTime->toDateTimeString(),

        'c1'            => $c1,

        'c2'            => $c2,
    ]);


    return $newPunch;
}
}