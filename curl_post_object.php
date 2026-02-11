<?php
$url = "https://api.restful-api.dev/objects";

$data = [
    "name" => "Stephanie Laptop",
    "data" => [
        "brand" => "Apple",
        "ram" => "8GB",
        "storage" => "128 SSD"
    ]
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "Error: " . curl_error($ch);
} else {
    echo $response; 
}

curl_close($ch);
?>
