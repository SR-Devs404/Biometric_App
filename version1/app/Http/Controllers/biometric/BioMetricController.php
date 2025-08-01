<?php

namespace App\Http\Controllers\biometric;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Leave;
use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Punch;
use App\Models\Settings;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Arr;


class BioMetricController extends Controller
{

    public function decryptData($request)
{
    // Step 1: Extract token from header
    $token = $request->header('Authorization');
    $token = str_replace('Bearer ', '', $token);

    // Step 2: If 'iv' and 'data' exist, perform decryption
    if ($request->has(['iv', 'data'])) {
        $iv = base64_decode($request->input('iv'));
        $ciphertext = base64_decode($request->input('data'));
        $secretKey = env('AES_SECRET');
        $key = hash('sha256', $secretKey, true);

        $decrypted = openssl_decrypt($ciphertext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        $payload = json_decode($decrypted, true);

        // Step 3: Validate decrypted payload and token
        if (!$payload || !$token) {
            abort(response()->json([
                'status' => 'fail',
                'message' => 'Missing or invalid token in payload'
            ], 400));
        }

        $settings = $this->settings;

        if (!Hash::check($token, $settings->api_token)) {
            abort(response()->json([
                'status' => 'fail',
                'message' => 'Invalid API token'
            ], 401));
        }

        return $payload; // Return decrypted data
    }

    // Step 4: If no 'iv' and 'data', still validate the token directly
    if (!$token) {
        abort(response()->json([
            'status' => 'fail',
            'message' => 'Missing Authorization token'
        ], 400));
    }

    $settings = $this->settings;

    if (!Hash::check($token, $settings->api_token)) {
        abort(response()->json([
            'status' => 'fail',
            'message' => 'Invalid API token'
        ], 401));
    }

    return null; // No encrypted payload, but token is valid
}


    public function verifyToken(Request $request)
{
    // Decrypt JSON payload
    try {
        
        $data = $this->decryptData($request);

        
        return response()->json(['status' => 'success', 'message' => 'Token verified'], 200);
        //return response('Token verified', 200);

    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => 'Decryption error', 'error' => $e->getMessage()], 500);
    }
}

    public function addDevice(Request $request)
{
    try {
        DB::beginTransaction();

        $data = $this->decryptData($request);  // Will abort early if token is invalid

        $user = User::where('role_id', 1)->whereNot('id', 1)->first();

        $existDeviceId = Device::where("device_id",$data['device_id'])->first();

        $existIP = Device::where("device_ip", $data['device_ip'])->first();

        if(!empty($existIP)){
             return response()->json([
            'status' => 'error',
            'message' => 'Decvice is already exist',
            'error' => 'Device is already exist please empty the list and click sync to get data from the server'
        ], 500);
        }

        if(!empty($existDeviceId)){
             return response()->json([
            'status' => 'error',
            'message' => 'Decvice is already exist',
            'error' => 'Device is already exist please empty the list and click sync to get data from the server'
        ], 500);
        }

        $device = Device::create([
            'device_id' => $data['device_id'],
            'device_ip' => $data['device_ip'],
            'location' => $data['location'],
            'branch' => $data['branch'],
            'created_by' => $user->id,
        ]);

        DB::commit();

        return response()->json([
            'status' => 'success',
            'success' => true,
            'message' => 'Device added successfully',
            'id' => $device->id
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Decryption or database error',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function deleteDevice(Request $request)
{
    try {
        DB::beginTransaction();

        $data = $this->decryptData($request); // Will abort if invalid token

        $user = User::where('role_id', 1)->whereNot('id', 1)->first();

        // Check if this device is linked to leave data
        $leaveExists = Leave::where('device_id', $data['server_id'])->exists();

        $punchExists = Punch::where('device_id',$data['server_id'])->exists();

        if ($leaveExists) {
            return response()->json(['status' => 'fail', 'message' => 'Device cannot be deleted'], 403);
        }

        if ($punchExists) {
            return response()->json(['status' => 'fail', 'message' => 'Device cannot be deleted'], 403);
        }

        $device = Device::find($data['server_id']);

        if (!$device) {
            return response()->json(['status' => 'fail', 'message' => 'Device not found'], 404);
        }

        $device->deleted_by = $user->id;
        $device->save();
        
        $device->delete();

        DB::commit();

        return response()->json([
            'status' => 'success',
            'success' => true,
            'message' => 'Device deleted successfully',
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack(); // Always roll back on error

        return response()->json([
            'status' => 'error',
            'message' => 'Decryption or database error',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function updateDevice(Request $request)
{
    try {
        DB::beginTransaction();

        $data = $this->decryptData($request); // Will abort if invalid token

        $user = User::where('role_id', 1)->whereNot('id', 1)->first();

        $device = Device::find($data['server_id']);

        if (!$device) {
            return response()->json(['status' => 'fail', 'message' => 'Device not found'], 404);
        }

        $device->device_ip = $data['device_ip'];
        $device->branch = $data['branch'];
        $device->location = $data['location'];
        $device->updated_by = $user->id;
        $device->save();

        DB::commit();

        return response()->json([
            'status' => 'success',
            'success' => true,
            'message' => 'Device deleted successfully',
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack(); // Always roll back on error

        return response()->json([
            'status' => 'error',
            'message' => 'Decryption or database error',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function userData(Request $request)
{
    try {
        DB::beginTransaction();

        $data = $this->decryptData($request);  // Decrypted JSON array

        if (!isset($data['user_data']) || !is_array($data['user_data'])) {
            throw new \Exception("Invalid or missing 'user_data'");
        }

        $lastUuid = null;

        foreach ($data['user_data'] as $user) {
            // Check if employee already exists
            $existEmployee = Employee::where('device_id',$user['server_id'])->where('uuid', $user['uid'])->first();

            if (!$existEmployee) {
                Employee::create([
                    'uuid'        => $user['uid'],
                    'user_id'     => $user['user_id'],
                    'device_name' => $user['name'],
                    'privilege'   => $user['privilege'],
                    'password'    => $user['password'],
                    'device_id'   => $user['server_id'],
                ]);
            }

            // Capture the last UID (outside of the "if" block)
            $lastUuid = $user['uid'];
        }


        DB::commit();

        return response()->json([
            'status' => 'success',
            'message' => 'Users created successfully',
            'auid' => $lastUuid
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'status' => 'error',
            'message' => 'Decryption or database error',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function punchData(Request $request)
{
    try {
        DB::beginTransaction();

        $data = $this->decryptData($request);  // Decrypted JSON array

        if (!isset($data['punch_data']) || !is_array($data['punch_data'])) {
            throw new \Exception("Invalid or missing 'punch_data'");
        }

        $groupedPunches = [];

        // Group punches by user and date
        foreach ($data['punch_data'] as $user) {
            $date = Carbon::parse($user['timestamp'])->toDateString();
            $key = $user['user_id'] . '_' . $date;
            $groupedPunches[$key][] = $user;
        }

        $lastAuid = null;

        foreach ($groupedPunches as $punches) {
            // Sort punches by time (oldest first)
            usort($punches, function ($a, $b) {
                return strtotime($a['timestamp']) - strtotime($b['timestamp']);
            });

            foreach ($punches as $punch) {
                $employee = Employee::where('user_id', $punch['user_id'])->first();
                if (!$employee) continue;

                $shift = Shift::find($employee->shift_id);
                if (!$shift) continue;

                // Skip if already exists
                $existPunch = Punch::where('device_id',$punch['server_id'])->where('auid', $punch['uid'])->first();
                if ($existPunch) continue;

                // Get last punch to toggle c2
                $lastPunch = Punch::where('user_id', $punch['user_id'])
                            ->orderByDesc('punch_date')
                            ->first();

                $shiftStart = Carbon::parse($shift->work_from);
                $shiftEnd = Carbon::parse($shift->work_to);
                $punchTime = Carbon::parse($punch['timestamp']);

                $isDayShift = $shiftStart->isBefore($shiftEnd) && $shiftStart->format('A') === 'AM' && $shiftEnd->format('A') === 'PM';
                $isNightShift = $shiftStart->isBefore($shiftEnd) && $shiftStart->format('A') === 'PM' && $shiftEnd->format('A') === 'AM';

                if ($isDayShift && $punchTime->isToday() && $punchTime->greaterThan(Carbon::today()->addHours(6))) {
                    // AM to PM shift (after 6 AM)
                    $alreadyPunchedTodayAfter6AM = Punch::where('user_id', $punch['user_id'])
                        ->where('punch_date', '>=', Carbon::today()->addHours(6))
                        ->exists();

                    if (!$alreadyPunchedTodayAfter6AM) {
                        $c2 = 'In';
                        $c1 = 1;
                    } else {
                        $c2 = $lastPunch && $lastPunch->c2 === 'In' ? 'Out' : 'In';
                        $c1 = $c2 === 'In' ? 1 : 0;
                    }

                } elseif (
                    $isNightShift &&
                    $punchTime->greaterThanOrEqualTo(Carbon::today()->addHours(18)) // After 6 PM
                ) {
                    // PM to AM shift (after 6 PM today)
                    $alreadyPunchedAfter6PM = Punch::where('user_id', $punch['user_id'])
                        ->where('punch_date', '>=', Carbon::today()->addHours(18))
                        ->exists();

                    if (!$alreadyPunchedAfter6PM) {
                        $c2 = 'In';
                        $c1 = 1;
                    } else {
                        $c2 = $lastPunch && $lastPunch->c2 === 'In' ? 'Out' : 'In';
                        $c1 = $c2 === 'In' ? 1 : 0;
                    }

                } else {
                    // Default toggle logic for other times/shifts
                    if ($lastPunch) {
                        $c2 = $lastPunch->c2 === 'In' ? 'Out' : 'In';
                        $c1 = $c2 === 'In' ? 1 : 0;
                    } else {
                        $c2 = 'In';
                        $c1 = 1;
                    }
                }


                // Handle attendance
                $timestamp = Carbon::parse($punch['timestamp']);
                $punchDate = $this->resolvePunchDate($timestamp, $shift);

                // Create attendance if needed
                $attendance = Attendance::where('user_id', $employee->id)
                    ->where('shift_id', $employee->shift_id)
                    ->where('att_date', $punchDate)
                    ->first();

                if (!$attendance) {
                    $this->createAttendanceForShift($employee->shift_id, $punchDate);
                    $attendance = Attendance::where('user_id', $employee->id)
                        ->where('shift_id', $employee->shift_id)
                        ->where('att_date', $punchDate)
                        ->first();
                }

                // Insert punch
                $punch = Punch::create([
                    'auid'        => $punch['uid'],
                    'user_id'     => $punch['user_id'],
                    'punch_date'  => $punch['timestamp'],
                    'employee_id' => $employee->id,
                    'shift_id'    => $employee->shift_id,
                    'status'      => $punch['status'],
                    'punch'       => $punch['punch'],
                    'device_id'   => $punch['server_id'],
                    'c1'          => $c1,
                    'c2'          => $c2,
                ]);

                // Update attendance
                $punchDate = $this->updatePunchDate($employee, $punchDate, $shift, $punch);
                $this->updateAttendanceData($employee, $punchDate, $shift);

                $lastAuid = $punch['uid'];
            }
        }

        DB::commit();

        return response()->json([
            'status'  => 'success',
            'message' => 'Log inserted successfully',
            'auid'    => $lastAuid
        ], 200);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage(),
            'error'   => $e->getMessage()
        ], 500);
    }
}

private function resolvePunchDate($timestamp, $shift)
{
    $shiftStart = Carbon::parse($shift->work_from);
    $shiftEnd = Carbon::parse($shift->work_to);

    // Overnight shift: spans across two days
    if ($shiftStart->gt($shiftEnd)) {
        if ($timestamp->format('H:i:s') < $shiftEnd->format('H:i:s')) {
            return $timestamp->copy()->subDay()->toDateString();
        }
    }

    return $timestamp->toDateString();
}

public function updatePunchDate($employee, $punchDate, $shift, $punch)
{
    if ($punch->c1 == 0) { // OUT punch only
    $shiftStart = Carbon::parse($shift->work_from);
    $shiftEnd = Carbon::parse($shift->work_to);

    $lastInPunch = Punch::where('user_id', $employee->id)
        ->where('c1', 1)
        ->latest('id')
        ->first();

    if ($lastInPunch && $lastInPunch->shift_id == $employee->shift_id) {
        $lastInPunchDate = Carbon::parse($lastInPunch->punch_date);
        $originalTime = Carbon::parse($punchDate)->format('H:i:s');

        // Case 1: AM to PM shift
        if ($shiftStart->isBefore($shiftEnd) && $shiftStart->format('A') === 'AM' && $shiftEnd->format('A') === 'PM') {
            if ($lastInPunchDate->isYesterday()) {
                $punchDate = $lastInPunchDate->format('Y-m-d') . ' ' . $originalTime;
            } elseif ($lastInPunchDate->isToday() && $lastInPunchDate->lt(Carbon::today()->addHours(6))) {
                $punchDate = Carbon::yesterday()->format('Y-m-d') . ' ' . $originalTime;
            }
        }

        // Case 2: PM to AM shift (night shift)
        elseif ($shiftStart->isAfter($shiftEnd) && $shiftStart->format('A') === 'PM' && $shiftEnd->format('A') === 'AM') {
            if ($lastInPunchDate->isYesterday()) {
                $punchDate = $lastInPunchDate->format('Y-m-d') . ' ' . $originalTime;
            } elseif ($lastInPunchDate->isToday() && $lastInPunchDate->lt(Carbon::today()->addHours(18))) { // before 6 PM today
                $punchDate = Carbon::yesterday()->format('Y-m-d') . ' ' . $originalTime;
            }
        }
    }
}
    elseif ($punch->c1 == 1) { // IN punch
    $shiftStart = Carbon::parse($shift->work_from);
    $shiftEnd = Carbon::parse($shift->work_to);

    $lastOutPunch = Punch::where('user_id', $employee->id)
        ->where('c1', 0)
        ->latest('id')
        ->first();

    if ($lastOutPunch && $lastOutPunch->shift_id == $employee->shift_id) {
        $lastOutPunchDate = Carbon::parse($lastOutPunch->punch_date);
        $originalTime = Carbon::parse($punchDate)->format('H:i:s');

        // Case 1: AM to PM shift (day shift)
        if ($shiftStart->isBefore($shiftEnd) && $shiftStart->format('A') === 'AM' && $shiftEnd->format('A') === 'PM') {
            if ($lastOutPunchDate->isYesterday()) {
                $punchDate = $lastOutPunchDate->format('Y-m-d') . ' ' . $originalTime;
            } elseif ($lastOutPunchDate->isToday() && $lastOutPunchDate->lt(Carbon::today()->addHours(6))) {
                $punchDate = Carbon::yesterday()->format('Y-m-d') . ' ' . $originalTime;
            }
        }

        // Case 2: PM to AM shift (night shift)
        elseif ($shiftStart->isAfter($shiftEnd) && $shiftStart->format('A') === 'PM' && $shiftEnd->format('A') === 'AM') {
            if ($lastOutPunchDate->isYesterday()) {
                $punchDate = $lastOutPunchDate->format('Y-m-d') . ' ' . $originalTime;
            } elseif ($lastOutPunchDate->isToday() && $lastOutPunchDate->lt(Carbon::today()->addHours(18))) { // before 6 PM
                $punchDate = Carbon::yesterday()->format('Y-m-d') . ' ' . $originalTime;
            }
        }
    }
}

    return $punchDate;
}

private function createAttendanceForShift($shiftId, $date)
{
    $usersInShift = Employee::where('shift_id', $shiftId)->get();
    foreach ($usersInShift as $user) {
        Attendance::create([
            'user_id'     => $user->id,
            'status'      => 3, // Absent
            'att_date'    => $date,
            'day'         => 0,
            'shift_id'    => $shiftId,
            'device_id'   => $user->device_id,
            'group_id'    => $user->group_id,
            'department_id' => $user->department,
            'role_id'     => $user->role_id
        ]);
    }
}


private function updateAttendanceData($employee, $date, $shift)
{
    $attendance = Attendance::where('user_id', $employee->id)
        ->where('att_date', $date)
        ->first();

    if (!$attendance) return;

    $device = Device::find($employee->device_id);

    $punches = Punch::where('user_id', $employee->user_id)
        ->whereDate('punch_date', $date)
        ->orderBy('punch_date')
        ->get();

    $inPunch = $punches->where('c1', 1)->first();
    $outPunch = $punches->where('c1', 0)->last();

    $inTime = $inPunch?->punch_date ? Carbon::parse($inPunch->punch_date) : null;
    $outTime = $outPunch?->punch_date ? Carbon::parse($outPunch->punch_date) : null;

    $workTime = null;
    $breakTime = null;
    $overTime = null;

    if ($inTime && $outTime && !$inTime->equalTo($outTime)) {
        // Total work duration
        $totalWorkSeconds = $inTime->diffInSeconds($outTime);

        // Break calculation
        $totalBreakSeconds = 0;

        if ($device->break == 0) {
            $sorted = $punches->sortBy('punch_date')->values();
            for ($i = 0; $i < $sorted->count() - 1; $i++) {
                $curr = $sorted[$i];
                $next = $sorted[$i + 1];
                if ($curr->c1 == 0 && $next->c1 == 1) {
                    $totalBreakSeconds += Carbon::parse($curr->punch_date)->diffInSeconds(Carbon::parse($next->punch_date));
                }
            }
        } else {
            $shiftStart = Carbon::parse($shift->work_from);
            $shiftEnd = Carbon::parse($shift->work_to);
            $isWithinShift = $inTime->between($shiftStart, $shiftEnd) && $outTime->between($shiftStart, $shiftEnd);

            if ($isWithinShift && $shift->break_hours) {
                $totalBreakSeconds = CarbonInterval::createFromFormat('H:i:s', $shift->break_hours)->totalSeconds;
            }
        }

        $netWorkSeconds = max(0, $totalWorkSeconds - $totalBreakSeconds);
        $workTime = gmdate('H:i:s', $netWorkSeconds);
        $breakTime = gmdate('H:i:s', $totalBreakSeconds);

        // Overtime check
        $expectedWorkSeconds = CarbonInterval::createFromFormat('H:i:s', $shift->total_work_hours)->totalSeconds ?? 0;
        $graceBefore = intval($shift->grace_before_start ?? 0);
        $graceAfter = intval($shift->grace_after_end ?? 0);

        $shiftStart = Carbon::parse($shift->work_from);
        $shiftEnd = Carbon::parse($shift->work_to);

        $graceStart = $shiftStart->copy()->subMinutes($graceBefore);
        $graceEnd = $shiftEnd->copy()->addMinutes($graceAfter);

        if ($netWorkSeconds > $expectedWorkSeconds &&
            ($inTime->lt($graceStart) || $outTime->gt($graceEnd))) {
            $overtimeSeconds = $netWorkSeconds - $expectedWorkSeconds;
            $overTime = gmdate('H:i:s', $overtimeSeconds);
        }
    }

    // Day calculation
    $dayFraction = 0.5;
    if ($inTime && $shift?->work_from && $shift?->work_to) {
        $shiftStart = Carbon::parse($shift->work_from);
        $shiftEnd = Carbon::parse($shift->work_to);
        $totalShift = $shiftStart->diffInSeconds($shiftEnd > $shiftStart ? $shiftEnd : $shiftEnd->addDay());
        $halfShiftTime = $shiftStart->copy()->addSeconds($totalShift / 2);
        $dayFraction = $inTime->gte($halfShiftTime) ? 1 : 0.5;
    }

    $status = $attendance->status;

    
        $status = $dayFraction == 1 ? 5 : 4;
    

    $attendance->update([
        'in_time'     => $inTime,
        'out_time'    => $outTime,
        'work_time'   => $workTime,
        'break_time'  => $breakTime,
        'over_time'   => $overTime,
        'day'         => $dayFraction,
        'status'      => $status,
    ]);
}


public function getDevice(Request $request)
{
    $this->decryptData($request); // Assuming token validation here

    $devices = Device::all();
    $latestPunch = Punch::orderBy('id', 'desc')->first();
    $latestUser = Employee::orderBy('id', 'desc')->first();
    $latestDevice = Device::orderBy('id', 'desc')->first();

    $device_data = [];
    $device_count = ['count' => 0];

    foreach ($devices as $device) {
        $device_data["device_{$device->id}"] = [
            "ip"        => $device->device_ip,
            "branch"    => $device->branch,
            "location"  => $device->location,
            "status"    => "Offline",
            "device_id" => $device->device_id,
            "send"      => 1,
            "id"        => $device->id,
            "auid"      => $latestPunch?->auid ?? 0,
            "uuid"      => $latestUser?->uuid ?? 0
        ];
    }

    // Extract count from latestDevice->device_id (e.g., "D-1" → 1)
    if ($latestDevice && preg_match('/D-(\d+)/', $latestDevice->device_id, $matches)) {
        $device_count['count'] = (int) $matches[1];
    }

    return response()->json([
        'device_data'   => $device_data,
        'device_count'  => $device_count
    ]);
}

}
