<?php
$id = "ff8081819782e69e019c472de5f83fd6";

$url = "https://api.restful-api.dev/objects/$id";

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    echo "HTTP Status Code: " . $httpCode . "\n";
    echo $response;
}

curl_close($ch);
?>
