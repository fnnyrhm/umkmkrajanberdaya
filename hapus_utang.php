<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.html");
  exit;
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id']);

// hapus pembayaran terkait dulu
$stmt = $conn->prepare("DELETE FROM pembayaran WHERE ref_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

// hapus utang/piutang (validasi user)
$stmt = $conn->prepare("DELETE FROM utang_piutang WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

header("Location: utang.php");
exit;
?>