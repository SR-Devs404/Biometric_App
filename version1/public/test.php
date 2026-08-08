<?php

$ip       = "103.163.44.246";
$port     = "8081";
$username = "admin";
$password = "password";

$url = "http://{$ip}:{$port}/ISAPI/AccessControl/AcsEvent?format=json";

$data = [
    "AcsEventCond" => [
        "searchID" => "1",
        "searchResultPosition" => 0,
        "maxResults" => 100,
        "major" => 5,
        "minor" => 0,
        "startTime" => "2026-08-06T00:00:00+05:30",
        "endTime"   => "2026-08-06T23:59:59+05:30"
    ]
];

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL            => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($data),

    CURLOPT_HTTPAUTH       => CURLAUTH_DIGEST,
    CURLOPT_USERPWD        => "$username:$password",

    CURLOPT_CONNECTTIMEOUT => 30,
    CURLOPT_TIMEOUT        => 120,

    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Accept: application/json",
        "Expect:"
    ],

    CURLOPT_VERBOSE => true,
]);

$verbose = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_STDERR, $verbose);

$response = curl_exec($ch);

$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "HTTP : ".$http."<br>";
echo "Curl Error : ".curl_errno($ch)."<br>";
echo curl_error($ch)."<br><br>";

echo "<pre>";
print_r($response);
echo "</pre>";

rewind($verbose);
echo "<pre>";
echo stream_get_contents($verbose);
echo "</pre>";

curl_close($ch);