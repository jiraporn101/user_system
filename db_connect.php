<?php
$host = "localhost";
$user = "it67040233101";
$pass = "S9Y0Z6Z2"; 
$dbname = "it67040233101";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่ได้: " . $conn->connect_error);
}
?>
