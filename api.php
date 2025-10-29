<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$host = "localhost";
$user = "root";
$pass = "";
$db = "disperkim_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die(json_encode(["error" => "DB connection failed"]));
}

$action = $_GET['action'] ?? '';

if ($action == 'login') {
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  $result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");
  if ($row = $result->fetch_assoc()) {
    echo json_encode(["success" => true, "user" => $row]);
  } else {
    echo json_encode(["success" => false, "message" => "Email atau password salah"]);
  }
}

elseif ($action == 'lapor') {
  $user_id = $_POST['user_id'];
  $pesan = $_POST['pesan'];

  $userRes = $conn->query("SELECT nama FROM users WHERE id='$user_id'");
  $user = $userRes->fetch_assoc();
  $nama = $user['nama'];

  $sql = "INSERT INTO keluhan (user_id, pesan) VALUES ('$user_id', '$pesan')";
  if ($conn->query($sql)) {
    // Kirim notifikasi ke Node.js (WA + Telegram)
    $payload = json_encode(["nama" => $nama, "pesan" => $pesan]);
    $ch = curl_init("http://localhost:5000/api/notif");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    curl_close($ch);

    echo json_encode(["success" => true, "message" => "Keluhan dikirim dan notifikasi telah dikirim"]);
  } else {
    echo json_encode(["success" => false, "message" => "Gagal mengirim keluhan"]);
  }
}

elseif ($action == 'get_keluhan') {
  $role = $_GET['role'];
  $user_id = $_GET['user_id'];
  if ($role == 'admin') {
    $res = $conn->query("SELECT k.*, u.nama FROM keluhan k JOIN users u ON k.user_id=u.id ORDER BY tanggal DESC");
  } else {
    $res = $conn->query("SELECT * FROM keluhan WHERE user_id='$user_id' ORDER BY tanggal DESC");
  }
  $data = [];
  while ($row = $res->fetch_assoc()) $data[] = $row;
  echo json_encode($data);
}

elseif ($action == 'update_status') {
  $id = $_POST['id'];
  $status = $_POST['status'];
  $conn->query("UPDATE keluhan SET status='$status' WHERE id='$id'");
  echo json_encode(["success" => true]);
}

$conn->close();
?>
