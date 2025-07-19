<?php

namespace App\Http\Controllers\biometric;
use App\Http\Controllers\Controller;
use App\Models\Leave;
use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;


class BioMetricController extends Controller
{

    public function decryptData($request)
{
    $iv = base64_decode($request->input('iv'));
    $ciphertext = base64_decode($request->input('data'));
    $key = hash('sha256', 'inadotsgnolebtiderc', true);

    $decrypted = openssl_decrypt($ciphertext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    $payload = json_decode($decrypted, true);

    if (!$payload || !isset($payload['api_token'])) {
        abort(response()->json(['status' => 'fail', 'message' => 'Missing or invalid token in payload'], 400));
    }

    $settings = $this->settings;

    if (!Hash::check($payload['api_token'], $settings->api_token)) {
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
            return response()->json(['status' => 'fail', 'message' => 'Device not found-'.$data['server_id']], 404);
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


}
