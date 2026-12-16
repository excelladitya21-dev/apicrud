<?php

header("Content-Type: application/json");

$koneksi = mysqli_connect("localhost", "root", "", "data_api");

if (!$koneksi) {

    echo json_encode([
        "status" => false,
        "message" => "Koneksi database gagal"
    ]);

    exit;
}

$query = mysqli_query($koneksi, "SELECT id, name, username, address FROM users");

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data, JSON_PRETTY_PRINT);

?>