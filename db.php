<?php
// db.php - koneksi database
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = ''; // jika kamu memakai password MySQL di XAMPP, masukkan di sini
$DB_NAME = 'disperkim_db';

$koneksi = mysqli_connect("localhost", "root", "", "disperkim_db");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
  die("Gagal konek DB: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");
?>
