<?php
include "config.php";

$user_id = $_SESSION['user_id'];

$nama = $_POST['nama'];
$tanggal = $_POST['tanggal'];
$nominal = $_POST['nominal'];
$jenis = $_POST['jenis'];

$stmt = $conn->prepare("
INSERT INTO utang_piutang (user_id, nama, jenis, tanggal, nominal, sisa)
VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("isssdd", $user_id, $nama, $jenis, $tanggal, $nominal, $nominal);
$stmt->execute();

header("Location: utang.php");
exit;