<?php
include "config.php";

$user_id = $_SESSION['user_id'];

$tanggal = $_POST['tanggal'];
$kategori = $_POST['kategori'];
$nominal = $_POST['nominal'];
$keterangan = $_POST['keterangan'];
$tipe = $_POST['tipe'];

// mapping ke sistem lama
if($tipe == "masuk"){
  $jenis = "penjualan";
} else {
  $jenis = "beban";
}

$stmt = $conn->prepare("
INSERT INTO transaksi (user_id, tanggal, jenis, deskripsi, nominal, metode)
VALUES (?, ?, ?, ?, ?, 'kas')
");

$stmt->bind_param("isssd", $user_id, $tanggal, $jenis, $keterangan, $nominal);
$stmt->execute();

header("Location: transaksi.php");