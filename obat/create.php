<?php
include "../db.php";

$response = null;
try {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $data = json_decode(file_get_contents("php://input"));
        $nama = $data->nama;
        $harga = $data->harga;
        $satuan = $data->satuan;

        // Membuat ID obat secara otomatis
        // YMDHIS dan rand digunakan agar id menjadi unik dengan menambahkan waktu dan angka random
        $id_obat = 'OBT' . date('YmdHis') . rand(100, 999);
        $q = "INSERT INTO obat (id_obat, nama, harga, satuan) VALUES (?, ?, ?, ?)";
        $conn->beginTransaction();
        $stmt_obat = $conn->prepare($q);
        $stmt_obat->execute([$id_obat, $nama, $harga, $satuan]);

        $conn->commit();

        $response['message'] = "Data Obat Berhasil Ditambahkan dengan ID: $id_obat";
    }
} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    $response['message'] = "GAGAL : " . $e->getMessage();
}

echo json_encode($response);
