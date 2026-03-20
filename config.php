<?php
$servername = "localhost:8889";
$username = "root";
$password = "root";  // nếu dùng MAMP
$dbname = "webcuahangbanhoa"; // hoặc tên database bạn đặt

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
