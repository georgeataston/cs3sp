<?php
require '../db.php';
require '../session.php';
require '../lib/url.php';

if (!isset($_SESSION['id'])) {
    echo("no permission");
    exit;
}

$rawUrl = $_GET['url'] ?? '';

if ($secure) {
    try {
        [$host, $dest] = vet_url($rawUrl);
    } catch (UrlRejectedException $e) {
        http_response_code(400);
        exit($e->getMessage());
    }
    
    $url = parse_url($rawUrl);
    $port = $url['port'] ?? (strtolower($url['scheme']) === 'https' ? 443 : 80);
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $rawUrl,
        CURLOPT_RESOLVE => ["$host:$port:$dest"],
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_RETURNTRANSFER => true,
    ]);

    $body = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($body == false || $status != 200) {
        http_response_code(502);
        exit('Could not fetch image');
    }

    echo $body;
} else {
    $data = @file_get_contents($rawUrl);
    
    if ($data == false) {
        http_response_code(502);
        exit('Could not fetch image');
    }
    
    echo $data;
}