<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'kasir_ayam_geprek';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>