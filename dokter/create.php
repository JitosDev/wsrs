<?php
include "../db.php";

$response = null;
try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $data = json_decode(file_get_contents("php://input"));

        $nama = $data->nama;
        $hp = $data->hp;
        $q = "INSERT INTO dok(id_dokter,nama,hp) VALUES (?,?,?)";
        $conn->beginTransaction();
        $stmt_dokter = $conn->prepare($q);
        $stmt_dokter->execute([$conn->lastInsertId(), $nama, $hp]);
        $conn->commit();
        $response['message'] = "Data Dokter Berhasil Ditambahkan";
    }
} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    $response['message'] = "GAGAL : " . $e->getMessage();
}
echo json_encode($response);
