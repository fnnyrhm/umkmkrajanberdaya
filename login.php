<?php
header('Content-Type: application/json');
include "config.php";

$kode = $_POST['kode'] ?? '';

$query = $conn->prepare("SELECT * FROM users WHERE kode_usaha=?");
$query->bind_param("s", $kode);
$query->execute();

$result = $query->get_result();

if($result->num_rows > 0){
  $user = $result->fetch_assoc();

  $_SESSION['user_id'] = $user['id'];

  echo json_encode([
    "status" => "success",
    "user_id" => $user['id']
  ]);
} else {
  echo json_encode(["status" => "fail"]);
}
?>