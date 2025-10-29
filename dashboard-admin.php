<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header('Location: login-admin.php'); exit;
}

// ambil semua keluhan beserta nama user bila ada
$sql = "SELECT k.*, u.nama as nama_user FROM keluhan k LEFT JOIN users u ON k.user_id = u.id ORDER BY k.created_at DESC";
$res = $mysqli->query($sql);
include 'header.php';
?>
<h2>Dashboard Admin - Keluhan Masuk</h2>
<table class="table">
  <thead><tr><th>ID</th><th>Pengirim</th><th>Judul</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
  <tbody>
    <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['nama_pengirim'] ? $r['nama_pengirim'] : $r['nama_user']) ?></td>
        <td><?= htmlspecialchars($r['judul']) ?></td>
        <td><?= $r['status'] ?></td>
        <td><?= $r['created_at'] ?></td>
        <td>
          <form action="proses_status.php" method="post" style="display:inline">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <select name="status">
              <option value="baru" <?= $r['status']=='baru' ? 'selected' : '' ?>>Baru</option>
              <option value="proses" <?= $r['status']=='proses' ? 'selected' : '' ?>>Proses</option>
              <option value="selesai" <?= $r['status']=='selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
            <button class="btn" type="submit">Update</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</main></body></html>
