<?php
// ============================================================================
// SYSTEM ENVIRONMENT CONFIGURATION OVERRIDES
// ============================================================================
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Force the master PHP engine configuration layers to drop execution ceilings
@ini_set('default_socket_timeout', 90);
@set_time_limit(90);

// ============================================================================
// DEVICE CONNECTION SETTINGS
// ============================================================================
$ip       = "103.163.44.246"; 
$port     = "8085"; 
$username = "admin"; 
$password = "Law@1234"; 

$endpoint = '/ISAPI/AccessControl/AcsEvent?format=json'; 
$url      = "http://{$ip}:{$port}{$endpoint}"; 

// ============================================================================
// REAL-TIME CHRONOLOGICAL RANGE ADJUSTMENT (Indian Standard Time +05:30)
// ============================================================================
// Searches an active 3-hour window covering the actual current afternoon timeline
$start_time = '2026-08-15T12:00:00+05:30'; 
$end_time   = '2026-08-15T15:15:00+05:30'; 

$payload = [
    "AcsEventCond" => [
        "searchID"             => (string) uniqid(), // Forces a fresh hardware query cache pass
        "searchResultPosition" => 0,
        "maxResults"           => 30, 
        "major"                => 5,  // Access Control Group
        "minor"                => 75, // Successful Face Recognition logs only
        "startTime"            => $start_time,
        "endTime"              => $end_time
    ]
];

echo "<pre><h2>Hikvision Biometric Synchronization Test Pipeline</h2>";
echo "Target Hardware Endpoint : {$url}\n";
echo "Target Query Context Window   : {$start_time} to {$end_time}\n\n";
echo "Opening direct network socket stream connection...\n";
flush();
ob_flush();

// ============================================================================
// OPTIMIZED cURL TRANSPORT ENGINE
// ============================================================================
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($payload), 
    
    // 1. FORCES EXPLICIT HANDSHAKE DIGEST TUNNELING
    CURLOPT_HTTPAUTH       => CURLAUTH_DIGEST,
    CURLOPT_USERPWD        => "{$username}:{$password}",
    
    CURLOPT_CONNECTTIMEOUT => 15, 
    CURLOPT_TIMEOUT        => 30, 
    
    // 2. MIMIC PYTHON REQUEST HEADERS
    CURLOPT_HTTPHEADER     => [
        "Content-Type: application/json", 
        "Accept: application/json",       
        "Expect:",
        "Connection: Keep-Alive" // FIX: Forces the router to reuse the single open socket channel
    ],
    
    CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1, 
    CURLOPT_FOLLOWLOCATION => false,                 
    CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_WHATEVER, 
    CURLOPT_TCP_NODELAY    => 1,
    
    // 3. FIX: TURN POOLING REUSE BACK ON 
    // This stops PHP from opening a second socket for the authenticated payload pass
    CURLOPT_FRESH_CONNECT  => false, 
    CURLOPT_FORBID_REUSE   => false  
]);


$response  = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// ============================================================================
// DATA DECONSTRUCTION & RENDERING LAYER
// ============================================================================
if (curl_errno($ch)) {
    echo "\n❌ <span style='color:red;'>cURL Network Error:</span> " . curl_error($ch) . "\n";
    echo "Error Code: " . curl_errno($ch) . "\n\n";
    echo "<strong>Troubleshooting Action Plan:</strong>\n";
    echo "1. The remote branch router firewall is blocking your server's IP address due to prior automated request floods.\n";
    echo "2. Please reboot the Salem branch internet gateway router to reset the NAT cache rules.\n";
} else {
    echo "Handshake Session Resolved: <strong>HTTP {$http_code}</strong>\n\n";
    
    if ($http_code === 200) {
        echo "<span style='color:green;'>✅ SUCCESS! Biometric punches retrieved successfully:</span>\n\n";
        $data_array = json_decode($response, true);
        
        if (isset($data_array['AcsEvent']['InfoList'])) {
            $infoList = $data_array['AcsEvent']['InfoList'];
            
            // Normalize single collection array layouts gracefully
            if (isset($infoList['major'])) {
                $infoList = [$infoList];
            }
            print_r($infoList);
        } else {
            echo "Connected cleanly, but zero face recognition records exist in this specific afternoon window.\n";
            print_r($data_array);
        }
    } else {
        echo "❌ <span style='color:orange;'>Terminal Processing Rejection:</span>\n";
        echo htmlspecialchars($response);
    }
}
echo "</pre>";
curl_close($ch);
?>
