<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warga') {
  header('Location: login-warga.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = $_SESSION['user']['id'];
  $nama = $_POST['nama_pengirim'] ?? $_SESSION['user']['nama'];
  $email = $_POST['email_pengirim'] ?? $_SESSION['user']['email'];
  $judul = $_POST['judul'] ?? '';
  $pesan = $_POST['pesan'] ?? '';

  $stmt = $mysqli->prepare("INSERT INTO keluhan (user_id, nama_pengirim, email_pengirim, judul, pesan) VALUES (?,?,?,?,?)");
  $stmt->bind_param("issss",$user_id,$nama,$email,$judul,$pesan);
  $stmt->execute();

  // optional: notifikasi WA/Telegram - panggil backend Node.js atau webhook (tidak disertakan di PHP ini)
  $success = "Keluhan terkirim. ID: " . $mysqli->insert_id;
}
include 'header.php';
?>
<h2>Buat Keluhan</h2>
<?php if(!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>
<form method="post" class="form">
  <label>Nama Pengirim<input name="nama_pengirim" value="<?=htmlspecialchars($_SESSION['user']['nama'])?>"></label>
  <label>Email Pengirim<input name="email_pengirim" value="<?=htmlspecialchars($_SESSION['user']['email'])?>"></label>
  <label>Judul<input name="judul" required></label>
  <label>Pesan<textarea name="pesan" rows="6" required></textarea></label>
  <button class="btn" type="submit">Kirim Keluhan</button>
</form>
</main></body></html>
