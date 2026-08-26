<?php

$host = "127.0.0.1";
$port = 3306;

$user = "root";
$password = "Vinayak@123";

$database = "live_ad_tracker";

$conn = new mysqli(
    $host,
    $user,
    $password,
    $database,
    $port
);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>