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

$stmt = $conn->prepare("DELETE FROM aset WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

header("Location: aset.php");
exit;
?>