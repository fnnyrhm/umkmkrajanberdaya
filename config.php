<?php
session_start();

$conn = new mysqli("localhost", "root", "", "umkm_app");

if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
?>