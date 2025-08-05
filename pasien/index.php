<?php
include "../db.php";
$nama = $_GET['nama'] ?? null;
$q = "SELECT * FROM pasien";
if ($nama != null) {
    $query = $q . "WHERE nama LIKE '%$nama%'";
}
$sql = $conn->query($q);
echo json_encode($sql->fetchAll(PDO::FETCH_ASSOC));
