<?php
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = intval($data['id']);
$new_username = $conn->real_escape_string($data['username']);
$new_password_raw = $data['password'];

if ($new_username == "" || $new_password_raw == "") {
    echo json_encode(["status"=>"error", "message"=>"Username & Password tidak boleh kosong!"]);
    exit;
}

$cek = $conn->query("SELECT id FROM users WHERE username='$new_username' AND id != $id");
if ($cek->num_rows > 0) {
    echo json_encode(["status"=>"error", "message"=>"Username sudah digunakan!"]);
    exit;
}

$new_password = password_hash($new_password_raw, PASSWORD_BCRYPT);

$sql = "UPDATE users SET username='$new_username', password='$new_password' WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error", "message"=>"Gagal memperbarui akun"]);
}
?>