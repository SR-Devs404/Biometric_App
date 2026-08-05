<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HikvisionService
{
    protected $ip;
    protected $username;
    protected $password;

    public function __construct($device)
    {
        $this->ip = $device->device_ip;
        $this->username = $device->username;
        $this->password = $device->password;
    }

    /**
     * Common Request Method
     */
    private function request($method, $url, $body = null)
    {
        try {

            $request = Http::withDigestAuth(
                $this->username,
                $this->password
            )
            ->timeout(20)
            ->connectTimeout(10)
            ->acceptJson();

            $options = [];

            if (!empty($body)) {
                $options['json'] = $body;
            }

            return $request->send(
                $method,
                "http://{$this->ip}{$url}",
                $options
            );

        } catch (\Exception $e) {

            return [
                'error'   => true,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Test Device Connection
     */
    public function testConnection()
    {
        $response = $this->request(
            'GET',
            '/ISAPI/AccessControl/UserInfo/Count?format=json'
        );

        if (is_array($response) && isset($response['error'])) {

            return [
                'success' => false,
                'status'  => 'Disconnected',
                'message' => $response['message']
            ];
        }

        if ($response->successful()) {

            return [
                'success' => true,
                'status'  => 'Connected',
                'message' => 'Device Connected Successfully',
                'data'    => $response->json()
            ];
        }

        return [
            'success' => false,
            'status'  => 'Disconnected',
            'message' => 'HTTP '.$response->status().' : '.$response->body()
        ];
    }

    /**
     * Device Information
     */
    public function getDeviceInfo()
    {
        return $this->request(
            'GET',
            '/ISAPI/System/deviceInfo'
        );
    }

    /**
     * Device Time
     */
    public function getDeviceTime()
    {
        return $this->request(
            'GET',
            '/ISAPI/System/time'
        );
    }

    /**
     * Employee Count
     */
    public function getEmployeeCount()
    {
        return $this->request(
            'GET',
            '/ISAPI/AccessControl/UserInfo/Count?format=json'
        );
    }

    /**
     * Employee Search
     */
    public function getEmployees($position = 0, $limit = 20, $groupId = 1)
    {
        $body = [
            "UserInfoSearchCond" => [
                "searchID" => uniqid(),
                "searchResultPosition" => $position,
                "maxResults" => $limit,
                "groupIdList" => [$groupId]
            ]
        ];

        return $this->request(
            'POST',
            '/ISAPI/AccessControl/UserInfo/Search?format=json',
            $body
        );
    }
}