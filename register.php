<?php
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$username = $conn->real_escape_string($data['username']);
$password_raw = $data['password'];

if ($username !== '' && $password_raw !== ''){
    $password = password_hash($password_raw, PASSWORD_BCRYPT);
    $sql = "INSERT INTO users (username, password, status) VALUES ('$username', '$password', 'offline')";
    $cek = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($cek);
    if ($result->num_rows > 0){
            echo json_encode(["status" => "error", "message" => "Gagal registrasi. User sudah terdaftar!"]);
    }elseif ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "Registrasi berhasil! Silahkan Login"]);
    } else {
            echo json_encode(["status" => "error", "message" => "Gagal registrasi"]);
    }
}else {
    echo json_encode(["status" => "error", "message" => "Username atau Password kosong!"]);
}

?>
