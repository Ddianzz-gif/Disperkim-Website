<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warga') {
  header('Location: login-warga.php'); exit;
}
$user_id = $_SESSION['user']['id'];
$res = $mysqli->query("SELECT * FROM keluhan WHERE user_id = $user_id ORDER BY created_at DESC");
include 'header.php';
?>
<h2>Riwayat Keluhan Saya</h2>
<p><a class="btn" href="laporan.php">Buat Keluhan Baru</a></p>
<table class="table">
  <thead><tr><th>ID</th><th>Judul</th><th>Status</th><th>Tanggal</th></tr></thead>
  <tbody>
    <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['judul']) ?></td>
        <td><?= $r['status'] ?></td>
        <td><?= $r['created_at'] ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</main></body></html>
