<?php

namespace App\Http\Controllers\biometric;
use App\Http\Controllers\Controller;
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
    public function verifyToken(Request $request)
{
    // Decrypt JSON payload
    try {
        $iv = base64_decode($request->input('iv'));
        $ciphertext = base64_decode($request->input('data'));
        $key = hash('sha256', 'inadotsgnolebtiderc', true);

        $decrypted = openssl_decrypt($ciphertext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        $payload = json_decode($decrypted, true);

        if (!$payload || !isset($payload['api_token'])) {
            return response()->json(['status' => 'fail', 'message' => 'Invalid token data'], 400);
        }

        $providedToken = trim($payload['api_token']);

        // Get saved hashed token from DB
        $settings = Settings::find(1);

        if(!$settings){
            return response()->json(['status' => 'fail', 'message' => 'Data Not Found'], 403);
        }

        if (!Hash::check($providedToken, $settings->api_token)) {
            return response()->json(['status' => 'fail', 'message' => 'Invalid API token - '. $providedToken], 401);
        }

        return response()->json(['status' => 'success', 'message' => 'Token verified'], 200);
        //return response('Token verified', 200);

    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => 'Decryption error', 'error' => $e->getMessage()], 500);
    }
}

    public function addDevice(Request $request){

        try {
          DB::beginTransaction();

        $iv = base64_decode($request->input('iv'));
        $ciphertext = base64_decode($request->input('data'));
        $key = hash('sha256', 'inadotsgnolebtiderc', true);

        $decrypted = openssl_decrypt($ciphertext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        $data = json_decode($decrypted, true);

        $user = User::where('role_id', 1)->whereNot('id', 1)->first();

        $settings = Settings::find(1);
        if (!Hash::check($data['api_token'], $settings->api_token)) {
            return response()->json(['status' => 'fail', 'message' => 'Invalid API token'], 401);
        }

        $device = Device::create([
                'device_id' => $data['device_id'],
                'device_ip' => $data['device_ip'],
                'location' => $data['location'],
                'branch' => $data['branch'],
                'created_by' => $user->id,
            ]);


       DB::commit();

                return response()->json(['status' => 'success','success' => true, 'message' => 'API Generated', 'id' => $device->id], 200);
            
        
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => 'Decryption error', 'error' => $e->getMessage()], 500);
    }
    }

}
