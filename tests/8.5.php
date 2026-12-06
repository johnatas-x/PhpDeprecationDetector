<?php
$ch = curl_init('https://www.php.net');
curl_exec($ch);
curl_close($ch);

$pdo = new PDO('mysql:host=localhost', 'user', 'pass', [
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
]);

file_get_contents('https://www.php.net');
var_dump($http_response_header);
