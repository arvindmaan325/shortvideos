<?php
$host = "192.168.1.20";
$user = "dev";
$pass = "Simsim";
$db   = "tiktokdb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>
