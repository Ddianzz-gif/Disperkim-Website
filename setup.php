<?php
// setup.php - jalankan sekali untuk membuat akun admin dan warga
require 'db.php';

// cek apakah sudah ada admin
$res = $mysqli->query("SELECT COUNT(*) as c FROM users");
$row = $res->fetch_assoc();
if ($row['c'] > 0) {
  echo "Users sudah ada. Hapus dahulu jika ingin reset.";
  exit;
}

$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$warga_pass = password_hash('warga123', PASSWORD_DEFAULT);

$stmt = $mysqli->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nama, $email, $pwd, $role);

// admin
$nama='Admin DISPERKIM';
$email='admin@disperkim.local';
$pwd=$admin_pass;
$role='admin';
$stmt->execute();

// warga sample
$nama='Budi Santoso';
$email='budi@warga.local';
$pwd=$warga_pass;
$role='warga';
$stmt->execute();

echo "Sample users created. Admin: admin@disperkim.local / admin123 ; Warga: budi@warga.local / warga123";
$stmt->close();
$mysqli->close();
?>
