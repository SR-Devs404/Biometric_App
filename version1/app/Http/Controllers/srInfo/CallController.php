<?php

namespace App\Http\Controllers\srInfo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function makeCall($phoneNumber)
    {
        // Prepare the ADB command with the correct format
        $command = "C:\platform-tools/adb shell am start -a android.intent.action.CALL -d tel:+91$phoneNumber";

        // Execute the command
        $output = null;
        $resultCode = null;

        // Use exec to run the command and capture output and result code
        exec($command, $output, $resultCode);

        // Check if the command executed successfully
        if ($resultCode === 0) {
            return response()->json(['success' => true,'message' => "Call triggered on your phone to +91$phoneNumber."]);
        } else {
            // Handle failure case (e.g., ADB not available or other errors)
            return response()->json(['success' => false,'message' => 'Failed to trigger call. Please check your setup.'], 500);
        }
    }

}
