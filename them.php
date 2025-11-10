<?php
require_once "connect.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$json = file_get_contents("php://input");
$data = json_decode($json, true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Không nhận được dữ liệu JSON"]);
    exit;
}

$hoten = $data["hoten"] ?? "";
$masv = $data["masv"] ?? "";
$lop = $data["lop"] ?? "";

if ($hoten == "" || $masv == "" || $lop == "") {
    echo json_encode(["success" => false, "message" => "Thiếu thông tin"]);
    exit;
}

$sql = "INSERT INTO sinhvien (hoten, masv, lop) VALUES ('$hoten', '$masv', '$lop')";
$result = mysqli_query($conn, $sql);

if ($result) {
    echo json_encode(["success" => true, "message" => "Thêm sinh viên thành công"]);
} else {
    echo json_encode(["success" => false, "message" => "Lỗi SQL: " . mysqli_error($conn)]);
}
?>
