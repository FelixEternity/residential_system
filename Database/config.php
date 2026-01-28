<?php
// ไฟล์: Database/config.php

// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$servername = "localhost";
$username = "root";   // <-- แก้ตรงนี้
$password = "";    // <-- แก้ตรงนี้
$dbname = "test";     // <-- แก้ตรงนี้

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // ตั้งค่าให้แจ้งเตือนเมื่อเกิด Error
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // กรณีเชื่อมต่อไม่ได้
    header('HTTP/1.1 500 Internal Server Error');
    echo "Connection failed: " . $e->getMessage();
    exit;
}
?>