<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class HikvisionService
{
    protected $ip;
    protected $port;
    protected $username;
    protected $password;

    /** Seconds to wait for another in-flight request to this device to finish. */
    protected $lockWaitTimeout = 25;

    /** Safety ceiling on how long the lock is held for. */
    protected $lockTtl = 45;

    /** How many times to retry the whole call on failure. */
    protected $maxRetries = 2;

    /** Seconds between retries. */
    protected $retryDelaySeconds = 4;

    /**
     * CRITICAL: seconds to wait between the 401 challenge (step 1) and the
     * authenticated request (step 2). Your device only tolerates a SINGLE
     * connection at a time — CURLAUTH_DIGEST automatic mode does both
     * connections back-to-back with zero delay, which always fails against
     * this device. Doing it manually lets us insert this pause.
     */
    protected $digestStepDelayUsec = 2000000; // 2 seconds — tune if needed

    public function __construct($device)
    {
        $this->ip       = $device->device_ip;
        $this->port     = $device->port;
        $this->username = $device->username;
        $this->password = $device->password;
    }

    protected function withLock(callable $callback)
    {
        $lockKey = "hikvision-lock:{$this->ip}:{$this->port}";
        $lock    = Cache::lock($lockKey, $this->lockTtl);

        try {
            return $lock->block($this->lockWaitTimeout, function () use ($callback) {
                return $this->retry($callback);
            });
        } catch (\Illuminate\Contracts\Cache\LockTimeoutException $e) {
            throw new \Exception(
                "Device {$this->ip}:{$this->port} is busy — could not get a free connection within {$this->lockWaitTimeout}s."
            );
        }
    }

    protected function retry(callable $callback)
    {
        $attempt   = 0;
        $lastError = null;

        while ($attempt <= $this->maxRetries) {
            try {
                return $callback();
            } catch (\Exception $e) {
                $lastError = $e;
                $attempt++;

                Log::warning('Hikvision call failed, retrying', [
                    'device'  => "{$this->ip}:{$this->port}",
                    'attempt' => $attempt,
                    'error'   => $e->getMessage(),
                ]);

                if ($attempt > $this->maxRetries) {
                    break;
                }

                sleep($this->retryDelaySeconds);
            }
        }

        throw $lastError;
    }

    /**
     * Core manual digest handshake. Replaces CURLOPT_HTTPAUTH => CURLAUTH_DIGEST.
     * Returns ['http_code' => int, 'body' => string].
     */
    
    // ─────────────────────────────────────────────────────────
    // PUBLIC API — unchanged signatures, same as your original class
    // ─────────────────────────────────────────────────────────

   private function request($method, $endpoint, $payload = null)
{
    return $this->withLock(function () use ($method, $endpoint, $payload) {

        $url = "http://{$this->ip}:{$this->port}{$endpoint}";

        Log::info('Calling Hikvision', [
            'url' => $url
        ]);

        $ch = curl_init();

        curl_setopt_array($ch, [

            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_HTTPAUTH       => CURLAUTH_DIGEST,
            CURLOPT_USERPWD        => "{$this->username}:{$this->password}",

            CURLOPT_CUSTOMREQUEST  => $method,

            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,

            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_TIMEOUT        => 60,

            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Accept: application/json",
                "Connection: keep-alive",
                "Expect:"
            ],

        ]);

        if ($payload) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        }
$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

$errorNo  = curl_errno($ch);
$errorMsg = curl_error($ch);

curl_close($ch);

if ($errorNo) {
    throw new \Exception($errorMsg);
}

if ($httpCode != 200) {
    throw new \Exception("HTTP {$httpCode} : {$response}");
}

return json_decode($response, true);
    });
}
public function testConnection()
{
    $url = "http://{$this->ip}:{$this->port}/ISAPI/System/deviceInfo";

    $ch = curl_init();

    curl_setopt_array($ch, [

        CURLOPT_URL            => $url,
        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_HTTPAUTH       => CURLAUTH_DIGEST,
        CURLOPT_USERPWD        => "{$this->username}:{$this->password}",

        CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,

        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT        => 60,

        CURLOPT_HTTPHEADER => [
            "Connection: keep-alive",
            "Expect:"
        ],

    ]);

    $response = curl_exec($ch);
    Log::info('Response Received', [
    'http' => curl_getinfo($ch, CURLINFO_HTTP_CODE),
    'errno' => curl_errno($ch),
    'error' => curl_error($ch),
]);

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
Log::error('Curl Failed', [
        'url'   => $url,
        'errno' => curl_errno($ch),
        'error' => curl_error($ch),
    ]);
        $message = curl_error($ch);

        curl_close($ch);

        return [
            'success' => false,
            'message' => $message
        ];
    }

    curl_close($ch);

    if ($httpCode != 200) {

        return [
            'success' => false,
            'message' => "HTTP Error {$httpCode}"
        ];
    }

    $xml = simplexml_load_string($response);

    return [
        'success'       => true,
        'message'       => 'Connection Successful',
        'device_name'   => (string)$xml->deviceName,
        'model'         => (string)$xml->model,
        'serial_number' => (string)$xml->serialNumber,
        'firmware'      => (string)$xml->firmwareVersion,
    ];
}

    public function getEmployees($start = 0, $limit = 20)
    {
        return $this->request(
            'POST',
            '/ISAPI/AccessControl/UserInfo/Search?format=json',
            [
                "UserInfoSearchCond" => [
                    "searchID" => "1",
                    "searchResultPosition" => $start,
                    "maxResults" => $limit
                ]
            ]
        );
    }

    public function getPunches($start = 0, $limit = 100, $startTime = null, $endTime = null)
{
    $response = $this->request(
        'POST',
        '/ISAPI/AccessControl/AcsEvent?format=json',
        [
            "AcsEventCond" => [
                "searchID" => "1",
                "searchResultPosition" => $start,
                "maxResults" => $limit,
                "major" => 5,
                "minor" => 0,
                "startTime" => $startTime,
                "endTime" => $endTime,
            ]
        ]
    );

    Log::info('HIKVISION PUNCH SEARCH RESULT', [
        'start' => $start,
        'limit' => $limit,
        'startTime' => $startTime,
        'endTime' => $endTime,
        'responseStatus' => $response['AcsEvent']['responseStatusStrg'] ?? null,
        'totalMatches' => $response['AcsEvent']['totalMatches'] ?? null,
        'returnedCount' => count(
            $response['AcsEvent']['InfoList'] ?? []
        ),
    ]);

    // Log the actual punches returned by Hikvision
    foreach ($response['AcsEvent']['InfoList'] ?? [] as $event) {

        Log::info('HIKVISION EVENT RECEIVED', [
            'employee' => $event['employeeNoString'] ?? null,
            'serialNo' => $event['serialNo'] ?? null,
            'time' => $event['time'] ?? null,
            'major' => $event['major'] ?? null,
            'minor' => $event['minor'] ?? null,
        ]);
    }

    return $response;
}
}