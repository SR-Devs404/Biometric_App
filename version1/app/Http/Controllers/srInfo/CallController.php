<?php

namespace App\Http\Controllers\srInfo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CallController extends Controller
{
    public function makeCall($phoneNumber)
{
    $command = "adb shell am start -a android.intent.action.CALL -d tel:+91$phoneNumber";
    exec($command);
    return response()->json(['message' => "Call triggered on your phone to $phoneNumber."]);
}

}
