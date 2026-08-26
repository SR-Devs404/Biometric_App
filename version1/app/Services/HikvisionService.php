<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class HikvisionService
{
    protected $ip;
    protected $port;
    protected $username;
    protected $password;

    /**
     * Maximum time to wait for another request to the same device/port.
     */
    protected $lockWaitTimeout = 60;

    /**
     * Lock lifetime.
     */
    protected $lockTtl = 90;

    /**
     * Number of retries after a failed request.
     */
    protected $maxRetries = 1;

    /**
     * Seconds between retries.
     */
    protected $retryDelaySeconds = 2;

    /**
     * Pacing delay to keep from triggering the branch router's flood firewall rules over WAN.
     */
    protected $pacingDelaySeconds = 0;

    /**
     * Connection timeout.
     */
    protected $connectTimeout = 15;

    /**
     * Total request timeout headroom for calculation processing tasks.
     * FIXED: Explicitly set to 60 seconds to stop host systems from forcing a 15s drop.
     */
    protected $requestTimeout = 60;

    public function __construct($device)
    {
        $this->ip       = $device->device_ip;
        $this->port     = $device->port;
        $this->username = $device->username;
        $this->password = $device->password;
    }

    /**
     * ---------------------------------------------------------
     * LOCK WORKFLOW SAFEGUARD
     * ---------------------------------------------------------
     */
    protected function withLock(callable $callback)
    {
        $lockKey = "hikvision-lock:{$this->ip}:{$this->port}";
        $lock = Cache::lock($lockKey, $this->lockTtl);

        try {
            return $lock->block($this->lockWaitTimeout, function () use ($callback) {
                return $this->retry($callback);
            });
        } catch (\Illuminate\Contracts\Cache\LockTimeoutException $e) {
            throw new \Exception(
                "Device {$this->ip}:{$this->port} is busy. Could not obtain connection lock within {$this->lockWaitTimeout} seconds."
            );
        }
    }

    /**
     * ---------------------------------------------------------
     * RETRY LOOP STABILITY
     * ---------------------------------------------------------
     */
    protected function retry(callable $callback)
    {
        $attempt = 0;
        $lastError = null;

        while ($attempt <= $this->maxRetries) {
            try {
                return $callback();
            } catch (\Throwable $e) {
                $lastError = $e;

                Log::warning('Hikvision request failed', [
                    'device' => "{$this->ip}:{$this->port}",
                    'attempt' => $attempt + 1,
                    'error' => $e->getMessage(),
                ]);

                $attempt++;
                if ($attempt > $this->maxRetries) {
                    break;
                }

                sleep($this->retryDelaySeconds);
            }
        }
        throw $lastError;
    }

    /**
     * ---------------------------------------------------------
     * CONSOLIDATED UNIFIED ENGINE REQUEST
     * ---------------------------------------------------------
     */
    private function request($method, $endpoint, $payload = null, $isXmlResponse = false)
    {
        return $this->withLock(function () use ($method, $endpoint, $payload, $isXmlResponse) {
            $url = "http://{$this->ip}:{$this->port}" . $endpoint;

            Log::info('HIKVISION REQUEST START', [
                'device' => "{$this->ip}:{$this->port}",
                'method' => $method,
                'endpoint' => $endpoint,
            ]);

            if ($this->pacingDelaySeconds > 0) {
                sleep($this->pacingDelaySeconds);
            }

            // SUCCESS FIX: Enforces Keep-Alive connection to lock the dynamic challenge socket
            $headers = [
                'Expect:',
                'Connection: Keep-Alive' 
            ];

            if ($payload !== null) {
                $headers[] = 'Content-Type: application/json';
                $headers[] = 'Accept: application/json';
            } else {
                $headers[] = $isXmlResponse ? 'Accept: application/xml' : 'Accept: application/json';
            }

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST  => $method,
                CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1, 
                CURLOPT_CONNECTTIMEOUT => $this->connectTimeout,
                CURLOPT_TIMEOUT        => $this->requestTimeout,
                /*
                 * THE LOW SPEED TRIGGER:
                 * FIXED: Increased parameters dynamically to give old firmware lines ample processing room
                 */
                CURLOPT_LOW_SPEED_LIMIT => 1,
                CURLOPT_LOW_SPEED_TIME  => 45,
                CURLOPT_HTTPHEADER     => $headers,
                CURLOPT_FOLLOWLOCATION => false,
                
                CURLOPT_HTTPAUTH       => CURLAUTH_DIGEST,
                CURLOPT_USERPWD        => "{$this->username}:{$this->password}",
                
                CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_WHATEVER, 
                CURLOPT_TCP_NODELAY    => 1,
                
                CURLOPT_FRESH_CONNECT  => false, 
                CURLOPT_FORBID_REUSE   => false
            ]);

            if ($payload !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_SLASHES));
            }

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $errorNo  = curl_errno($ch);
            $errorMsg = curl_error($ch);
            curl_close($ch);

            if ($errorNo) {
                throw new \Exception("Hikvision connection failed: {$errorMsg} (cURL Error Code: {$errorNo})");
            }

            if ($httpCode < 200 || $httpCode >= 300) {
                throw new \Exception("Hikvision HTTP {$httpCode}: " . ($response ?: 'Empty response context.'));
            }

            if ($isXmlResponse) {
                $xml = simplexml_load_string($response);
                if (!$xml) {
                    throw new \Exception('Invalid XML response format from Hikvision terminal.');
                }
                return json_decode(json_encode($xml), true);
            }

            $decoded = json_decode($response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Invalid JSON format response from Hikvision: ' . json_last_error_msg());
            }

            Log::info('HIKVISION REQUEST SUCCESS', [
                'device' => "{$this->ip}:{$this->port}",
                'endpoint' => $endpoint,
            ]);

            return $decoded;
        });
    }

    /**
     * ---------------------------------------------------------
     * CORE GET PUNCHES METHOD
     * ---------------------------------------------------------
     */
    public function getPunches($start = 0, $limit = 30, $startTime = null, $endTime = null)
    {
        $response = $this->request(
            'POST',
            '/ISAPI/AccessControl/AcsEvent?format=json',
            [
                'AcsEventCond' => [
                    'searchID'             => (string) uniqid(), 
                    'searchResultPosition' => (int) $start,
                    'maxResults'           => (int) $limit,
                    'major'                => 5,
                    'minor'                => 0, // FIXED: Changed from 75 to 0 to dynamically accept ALL log entries
                    'startTime'            => $startTime,
                    'endTime'              => $endTime,
                ],
            ]
        );

        // FIXED: Closed out your trailing incomplete file structure loop cleanly
        Log::info('HIKVISION PUNCH SEARCH RESULT', [
            'device'        => "{$this->ip}:{$this->port}",
            'start'         => $start,
            'limit'         => $limit,
            'startTime'     => $startTime,
            'endTime'       => $endTime,
            'totalMatches'  => $response['AcsEvent']['totalMatches'] ?? 0,
            'returnedCount' => isset($response['AcsEvent']['InfoList']) ? count($response['AcsEvent']['InfoList']) : 0
        ]);

        return $response;
    }
     /** * --------------------------------------------------------- * GET EMPLOYEES * --------------------------------------------------------- */ 
    public function getEmployees( $start = 0, $limit = 20 ) {
        return $this->request( 'POST', '/ISAPI/AccessControl/UserInfo/Search?format=json', [ 'UserInfoSearchCond' => [ 'searchID' => '1', 'searchResultPosition' => $start, 'maxResults' => $limit, ], ] ); }

 /**
     * ---------------------------------------------------------
     * CORE TEST CONNECTION
     * ---------------------------------------------------------
     */
    public function testConnection()
    {
        try {
            $responseArray = $this->request('GET', '/ISAPI/System/deviceInfo', null, true);

            Log::info('HIKVISION TEST CONNECTION SUCCESS', [
                'device' => "{$this->ip}:{$this->port}",
                'device_name' => $responseArray['deviceName'] ?? 'Unknown',
                'model' => $responseArray['model'] ?? 'Unknown',
            ]);

            return [
                'success'       => true,
                'message'       => 'Connection Successful',
                'device_name'   => $responseArray['deviceName'] ?? 'Unknown',
                'model'         => $responseArray['model'] ?? 'Unknown',
                'serial_number' => $responseArray['serialNumber'] ?? 'Unknown',
                'firmware'      => $responseArray['firmwareVersion'] ?? 'Unknown',
            ];
        } catch (\Throwable $e) {
            Log::error('HIKVISION TEST CONNECTION FAILED', [
                'device' => "{$this->ip}:{$this->port}",
                'error'  => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
      
        }
