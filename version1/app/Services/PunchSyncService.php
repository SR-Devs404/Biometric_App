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
     * Sync punches from one device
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

    $response = $hikvision->getPunches(
        $start,
        $limit,
        $startTime,
        $endTime
    );

    if (!isset($response['AcsEvent']['InfoList'])) {
        break;
    }



            foreach ($response['AcsEvent']['InfoList'] as $event) {

                $result = $this->processDevicePunch($device, $event);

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

            $start += $limit;

        } while (
            isset($response['AcsEvent']['responseStatusStrg']) &&
            $response['AcsEvent']['responseStatusStrg'] == 'MORE'
        );
 Log::info('Punch Sync Summary', [
    'device' => $device->device_name,
    'inserted' => $inserted,
    'duplicate' => $duplicate,
    'failed' => $failed,
]);
        return [
            'success'   => true,
            'inserted'  => $inserted,
            'duplicate' => $duplicate,
            'failed'    => $failed,
        ];
       
    }

    /**
     * Process one punch event
     */
   private function processDevicePunch(Device $device, array $event)
{
    try {

        Log::info('HIKVISION EVENT', $event);
        if ($event['minor'] != 75) {
    Log::info('Skipped - Minor '.$event['minor']);
    return 'failed';
}

        if (!isset($event['minor'])) {
            Log::info('Skipped - Minor missing', $event);
            return 'failed';
        }

        if (empty($event['employeeNoString'])) {
            Log::info('Skipped - Employee Code Missing', $event);
            return 'failed';
        }


       $employee = Employee::where('employee_code', $event['employeeNoString'])
    ->where('device_id', $device->id)
    ->first();

if (!$employee) {

    Log::warning('Employee Not Found - Creating Default Employee', [
        'employee_code' => $event['employeeNoString'],
        'device_id'     => $device->id,
    ]);

    $employee = Employee::create([
        'employee_code' => $event['employeeNoString'],
        'name'          => $event['name'] ?? $event['employeeNoString'],
        'device_id'     => $device->id,

        // Default values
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

        $exists = Punch::where('device_id', $device->id)
            ->where('auid', $event['serialNo'])
            ->exists();

        if ($exists) {
            Log::info('Duplicate Punch', [
                'serialNo' => $event['serialNo']
            ]);

            return 'duplicate';
        }
   Log::info('HIKVISION RAW EVENT', $event);
        $this->savePunch($device, $employee, $event);

        Log::info('Punch Inserted', [
            'employee' => $event['employeeNoString'],
            'serialNo' => $event['serialNo']
        ]);

        return 'inserted';

    } catch (\Exception $e) {

        Log::error('Punch Sync Error', [
            'device_id' => $device->id,
            'message' => $e->getMessage(),
        ]);

        return 'failed';
    }
}
    /**
     * Step 3 only
     * Prepare punch data
     * Step 4 will contain attendance calculation
     */
   private function savePunch(Device $device, Employee $employee, array $event)
{
    Log::info('Saving Punch', [
        'employee' => $employee->employee_code,
        'serialNo' => $event['serialNo'],
        'time' => $event['time'],
    ]);

    $punchTime = Carbon::parse($event['time'])
                    ->setTimezone('Asia/Kolkata');
$lastPunch = Punch::where('employee_id', $employee->id)
    ->whereDate('punch_date', $punchTime->toDateString())
    ->orderByDesc('punch_date')
    ->first();

    if (!$lastPunch) {
        $c1 = 1;
        $c2 = 'In';
    } else {
        if ($lastPunch->c2 == 'In') {
            $c1 = 0;
            $c2 = 'Out';
        } else {
            $c1 = 1;
            $c2 = 'In';
        }
    }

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
    ]);

    // Update attendance immediately after punch
    app(AttendanceService::class)
        ->updateAttendanceAfterPunch($employee, $punchTime);

    Log::info('Punch Saved', [
        'employee' => $employee->employee_code,
        'punch_id' => $newPunch->id,
        'c2' => $c2,
    ]);
}
}