<?php

$koneksi = mysqli_connect("localhost", "root", "", "data_api");

if (!$koneksi) {
    die("DATABASE ERROR: " . mysqli_connect_error());
}

$url = "https://jsonplaceholder.typicode.com/users";

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$json = curl_exec($ch);

if ($json === false) {
    die("CURL ERROR: " . curl_error($ch));
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "HTTP CODE: " . $httpCode . "<br><br>";

if ($httpCode != 200) {
    die("API tidak mengembalikan data dengan benar.");
}

$data = json_decode($json, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("JSON ERROR: " . json_last_error_msg());
}

echo "Jumlah data dari API: " . count($data) . "<br><br>";

foreach ($data as $user) {

    $id = $user["id"];
    $name = $user["name"];
    $username = $user["username"];

    $address = $user["address"];

    $alamat = $address["street"] . ", " .
              $address["suite"] . ", " .
              $address["city"] . ", " .
              $address["zipcode"];

    $query = "INSERT INTO users
              (id, name, username, address)
              VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "isss",
        $id,
        $name,
        $username,
        $alamat
    );

    if (!mysqli_stmt_execute($stmt)) {
        echo "GAGAL INSERT ID $id: " . mysqli_error($koneksi) . "<br>";
    } else {
        echo "Berhasil memasukkan: $name<br>";
    }
}

echo "<br><b>SELESAI</b>";

?>