<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';

  $stmt = $mysqli->prepare("SELECT id,nama,password,role FROM users WHERE email=? AND role='warga' LIMIT 1");
  $stmt->bind_param("s",$email);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($row = $res->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
      $_SESSION['user'] = ['id'=>$row['id'],'nama'=>$row['nama'],'email'=>$email,'role'=>$row['role']];
      header('Location: dashboard-warga.php');
      exit;
    }
  }
  $error = "Email atau password salah.";
}
include 'header.php';
?>
<h2>Login Warga</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post" class="form">
  <label>Email<input type="email" name="email" required></label>
  <label>Password<input type="password" name="password" required></label>
  <button class="btn" type="submit">Login</button>
</form>
</main></body></html>
