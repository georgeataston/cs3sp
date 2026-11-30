<?php
require '../db.php';
require '../session.php';
require '../lib/url.php';
require '../lib/image.php';

if (!isset($_SESSION['id'])) {
    echo("no permission");
    exit;
}

$rawUrl = $_GET['url'] ?? '';

if ($secure) {
    try {
        $vettedUrl = vet_url($rawUrl);
    } catch (UrlRejectedException $e) {
        http_response_code(400);
        exit("Invalid URL");
    }

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $vettedUrl['url'],
        CURLOPT_RESOLVE => ["{$vettedUrl['host']}:{$vettedUrl['port']}:{$vettedUrl['ip']}"],
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_RETURNTRANSFER => true,
    ]);

    $body = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if (!is_string($body)|| $body == '' || $status != 200) {
        http_response_code(502);
        exit('Could not fetch image');
    }

    try {
        $safe = returnSafeImage($body);
    } catch (InvalidUrlResponseException $e) {
        http_response_code(415);
        exit('Invalid URL response type.');
    }

    header("Content-Type: " . getImageType($safe));
    echo $safe;
} else {
    $data = @file_get_contents($rawUrl);
    
    if ($data == false) {
        http_response_code(502);
        exit('Could not fetch image');
    }
    
    echo $data;
}