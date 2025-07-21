<?php

namespace App\Http\Controllers\biometric;
use App\Http\Controllers\Controller;
use App\Models\Leave;
use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Punch;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Arr;


class BioMetricController extends Controller
{

    public function decryptData($request)
{
    $token = $request->header('Authorization'); // Get header like: Bearer xyz
    $token = str_replace('Bearer ', '', $token);

    $iv = base64_decode($request->input('iv'));
    $ciphertext = base64_decode($request->input('data'));
    $secretKey = env('AES_SECRET');
    $key = hash('sha256',$secretKey , true);

    $decrypted = openssl_decrypt($ciphertext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    $payload = json_decode($decrypted, true);

    if (!$payload || !isset($token)) {
        abort(response()->json(['status' => 'fail', 'message' => 'Missing or invalid token in payload'], 400));
    }

    $settings = $this->settings;

    if (!Hash::check($token, $settings->api_token)) {
        abort(response()->json(['status' => 'fail', 'message' => 'Invalid API token'], 401));
    }

    return $payload;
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

        if ($leaveExists) {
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
            Employee::create([
                'uuid' => $user['uid'],
                'user_id' => $user['user_id'],
                'device_name' => $user['name'],
                'privilege' => $user['privilege'],
                'password' => $user['password'],
                'device_id' => $user['server_id'],
            ]);
           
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

public function punchData(Request $request){

    try {
        DB::beginTransaction();

        $data = $this->decryptData($request);  // Decrypted JSON array

        if (!isset($data['punch_data']) || !is_array($data['punch_data'])) {
            throw new \Exception("Invalid or missing 'punch_data'");
        }

        $groupedPunches = [];

foreach ($data['punch_data'] as $user) {
    $date = Carbon::parse($user['timestamp'])->toDateString(); // Extract YYYY-MM-DD
    $key = $user['user_id'] . '_' . $date;

    $groupedPunches[$key][] = $user;
}

$lastAuid = null;

foreach ($groupedPunches as $punches) {
    // Sort by timestamp (earliest first)
    usort($punches, function ($a, $b) {
        return strtotime($a['timestamp']) - strtotime($b['timestamp']);
    });

    foreach ($punches as $index => $punch) {
        $employee = Employee::where('user_id', $punch['user_id'])->first();

        if (!$employee) continue;

        $isFirst = $index === 0;
        $c1 = $isFirst ? 1 : 0;
        $c2 = $isFirst ? 'In' : 'Out';

        Punch::create([
            'auid' => $punch['uid'],
            'user_id' => $punch['user_id'],
            'punch_date' => $punch['timestamp'],
            'employee_id' => $employee->id,
            'status' => $punch['status'],
            'punch' => $punch['punch'],
            'device_id' => $punch['server_id'],
            'c1' => $c1,
            'c2' => $c2,
        ]);

        $lastAuid = $punch['uid'];
    }
}


        DB::commit();

        return response()->json([
            'status' => 'success',
            'message' => 'Log inserted successfully',
            'auid' => $lastAuid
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


}
