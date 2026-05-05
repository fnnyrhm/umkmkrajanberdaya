<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.html");
  exit;
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['id'])){
  die("ID tidak ditemukan!");
}

$id = intval($_GET['id']);

// ambil aset milik user
$stmt = $conn->prepare("SELECT status FROM aset WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
  die("Aset tidak ditemukan / bukan milik user!");
}

$data = $result->fetch_assoc();
$statusSekarang = intval($data['status']);

$statusBaru = ($statusSekarang == 1) ? 0 : 1;

// update status
$stmt = $conn->prepare("UPDATE aset SET status=? WHERE id=? AND user_id=?");
$stmt->bind_param("iii", $statusBaru, $id, $user_id);
$stmt->execute();

header("Location: aset.php");
exit;
?>