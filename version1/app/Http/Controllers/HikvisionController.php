<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HikvisionController extends Controller
{
    public function test()
    {
        $ip = "103.163.44.246";
        $username = "admin";
        $password = "Law@1234";

        $url = "http://{$ip}/ISAPI/AccessControl/UserInfo/Search?format=json";

        $body = [
            "UserInfoSearchCond" => [
                "searchID" => uniqid(),
                "maxResults" => 20,
                "searchResultPosition" => 0,
                "groupIdList" => [1]
            ]
        ];

        try {

            $response = Http::withDigestAuth($username, $password)
                ->timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->post($url, $body);

            return response()->json([
                'status' => $response->status(),
                'success' => $response->successful(),
                'headers' => $response->headers(),
                'body' => $response->body(),
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ]);

        }
    }
}