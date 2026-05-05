<?php
include "config.php";

$user_id = $_SESSION['user_id'];

$nama = $_POST['nama'];
$tanggal = $_POST['tanggal'];
$harga = $_POST['harga'];

$stmt = $conn->prepare("
INSERT INTO aset (user_id, nama, tanggal, harga)
VALUES (?, ?, ?, ?)
");

$stmt->bind_param("issd", $user_id, $nama, $tanggal, $harga);
$stmt->execute();

header("Location: aset.php");