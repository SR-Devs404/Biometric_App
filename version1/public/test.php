<?php

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => "http://103.163.44.246/ISAPI/System/deviceInfo",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_USERPWD => "admin:Law@1234",
    CURLOPT_HTTPAUTH => CURLAUTH_DIGEST,
]);

$result = curl_exec($ch);

echo "Error: " . curl_error($ch) . "<br><br>";
echo "HTTP Code: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . "<br><br>";
echo "<pre>";
echo htmlspecialchars($result);
echo "</pre>";

curl_close($ch);