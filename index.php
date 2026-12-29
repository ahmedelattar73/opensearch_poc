<?php
$ch = curl_init(getenv('OPENSEARCH_URL') . '/app-logs/_doc');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode([
        '@timestamp' => gmdate('c'),
        'message' => 'order number =' . rand(1, 10000),
        'path' => $_SERVER['REQUEST_URI'],
        'method' => $_SERVER['REQUEST_METHOD'],
        'ip' => $_SERVER['REMOTE_ADDR'],
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
    ]),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 3,
    CURLOPT_USERPWD => getenv('OPENSEARCH_USERNAME') . ':' . getenv('OPENSEARCH_PASSWORD'),
    CURLOPT_SSL_VERIFYPEER => false, // self-signed cert: local demo only
    CURLOPT_SSL_VERIFYHOST => 0,
]);
curl_exec($ch);
$s = curl_getinfo($ch, CURLINFO_HTTP_CODE);
?>
<h1>Hello World</h1>
<small>OpenSearch log: <?= $s >= 200 && $s < 300 ? 'ok' : "failed ($s)" ?></small>
