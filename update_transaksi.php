<?php
include "config.php";

$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$deskripsi = $_POST['deskripsi'];
$nominal = $_POST['nominal'];
$user_id = $_SESSION['user_id'];

$conn->query("
  UPDATE transaksi 
  SET tanggal='$tanggal',
      deskripsi='$deskripsi',
      nominal='$nominal'
  WHERE id=$id AND user_id=$user_id
");

header("Location: transaksi.php");