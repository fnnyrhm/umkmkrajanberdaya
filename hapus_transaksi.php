<?php
include "config.php";

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$conn->query("
  DELETE FROM transaksi 
  WHERE id=$id AND user_id=$user_id
");

header("Location: transaksi.php");