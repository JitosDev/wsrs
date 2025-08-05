<?php
include "../db.php";

$response = null;
try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $data = json_decode(file_get_contents("php://input"));

        $nama = $data->nama;
        $hp = $data->hp;
        $email = $data->email;
        
        $q = "INSERT INTO pasien (nama, hp, email) VALUES (?, ?, ?)";
        $conn->beginTransaction();
        $stmt_pasien = $conn->prepare($q);
        $stmt_pasien->execute([$nama, $hp, $email]);

        $conn->commit();

        $response['message'] = "Data Pasien Berhasil Ditambahkan";
    }
} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    $response['message'] = "GAGAL : " . $e->getMessage();
}

echo json_encode($response);
