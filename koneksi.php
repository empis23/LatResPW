<?php

session_start();

$host = "localhost";
$username = "root";
$password = "";
$db = "toko_roti";

$connection = mysqli_connect($host, $username, $password, $db);

if ($connection->connect_error) {
    die("Koneksi gagal: " . $connection->connect_error);
}

$connection->set_charset("utf8mb4");
?>