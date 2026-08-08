<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class HikvisionTestController extends Controller
{

    public function testConnection()
    {

        $ip = "192.168.1.100";
        $username = "admin";
        $password = "your_password";


        $url = "http://".$ip."/ISAPI/System/deviceInfo";


        try {

            $response = Http::timeout(10)
                ->withDigestAuth(
                    $username,
                    $password
                )
                ->get($url);



            return response()->json([

                "status" => $response->status(),

                "success" => $response->successful(),

                "device_response" => $response->body()

            ]);


        } catch(\Exception $e) {


            return response()->json([

                "success"=>false,

                "error"=>$e->getMessage()

            ]);

        }

    }

}