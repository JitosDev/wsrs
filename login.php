<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"));
$username = $data->username;
$password = sha1($data->password);

$q = "SELECT * FROM user WHERE username='$username' AND password='$password'";

$sql = $conn->query($q);
$result = $sql->fetch(PDO::FETCH_ASSOC);
$response = null;

if ($result != false) {
    $id_pasien = $result['id_pasien'];
    $q = "SELECT * FROM pasien WHERE id_pasien='$id_pasien'";
    $result = $conn->query($q)->fetch(PDO::FETCH_ASSOC);
    $result = ($result != false) ? $result : null;
    $response['message'] = "Selamat datang" . $result['username'];
    $response['user'] = $result;
    $response['user']['id_pasien'] = $result;
} else {
    http_response_code(401);
    $response['message'] = "Username atau password Salah";
    $response['user'] = null;
}
echo json_encode($response);
