<?php

// Simple test for M-Pesa access token
require_once 'vendor/autoload.php'; // Load Laravel environment

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$consumerKey = config('mpesa.consumer_key');
$consumerSecret = config('mpesa.consumer_secret');
$environment = config('mpesa.environment');
$oauthBase = config('mpesa.urls.' . $environment . '.oauth');
$url = $oauthBase . '?grant_type=client_credentials';

echo "Environment: $environment\n";
echo "OAuth Base: $oauthBase\n";
echo "Full URL: $url\n";
echo "Consumer Key: " . substr($consumerKey, 0, 10) . "...\n";

$credentials = base64_encode($consumerKey . ':' . $consumerSecret);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Basic ' . $credentials,
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For testing only

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

if ($httpCode == 200) {
    $data = json_decode($response, true);
    if (isset($data['access_token'])) {
        echo "✅ Access token obtained successfully!\n";
    } else {
        echo "❌ No access token in response\n";
    }
} else {
    echo "❌ HTTP request failed\n";
}