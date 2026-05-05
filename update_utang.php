<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.html");
  exit;
}

$user_id = $_SESSION['user_id'];

$id = intval($_POST['id']);
$nama = $_POST['nama'];
$tanggal = $_POST['tanggal'];
$jenis = $_POST['jenis'];
$nominal = floatval($_POST['nominal']);
$sisa = floatval($_POST['sisa']);

if($sisa < 0){
  die("Sisa tidak boleh minus!");
}

$stmt = $conn->prepare("
UPDATE utang_piutang 
SET nama=?, tanggal=?, jenis=?, nominal=?, sisa=?
WHERE id=? AND user_id=?
");

$stmt->bind_param("sssddii", $nama, $tanggal, $jenis, $nominal, $sisa, $id, $user_id);
$stmt->execute();

header("Location: utang.php");
exit;
?>