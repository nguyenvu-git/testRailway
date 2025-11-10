<?php
// Kết nối MySQL trên Railway thông qua environment variables
$servername = getenv('MYSQLHOST') ?: 'db-xxxxxx.railway.app'; // fallback nếu chạy local
$username   = getenv('MYSQLUSER') ?: 'root';
$password   = getenv('MYSQLPASSWORD') ?: 'gSLYJpHNbfiDaUsqyuqynnzgASCLhalB';
$database   = getenv('MYSQLDATABASE') ?: 'railway';
$port       = getenv('MYSQLPORT') ?: 3306;

$conn = mysqli_connect($servername, $username, $password, $database, $port);

if (!$conn) {
    die(json_encode(["success" => false, "message" => "Kết nối thất bại: " . mysqli_connect_error()]));
}
?>
