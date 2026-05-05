<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.html");
  exit;
}

$user_id = $_SESSION['user_id'];

$id = intval($_POST['id']);
$bayar = floatval($_POST['bayar']);

if($bayar <= 0){
  die("Nominal pembayaran tidak valid!");
}

// ambil data lama + validasi milik user
$stmt = $conn->prepare("SELECT * FROM utang_piutang WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if(!$data){
  die("Data tidak ditemukan!");
}

if($bayar > $data['sisa']){
  die("Pembayaran melebihi sisa!");
}

$sisaBaru = $data['sisa'] - $bayar;

// update sisa
$stmt = $conn->prepare("UPDATE utang_piutang SET sisa=? WHERE id=? AND user_id=?");
$stmt->bind_param("dii", $sisaBaru, $id, $user_id);
$stmt->execute();

// simpan riwayat pembayaran
$stmt = $conn->prepare("
INSERT INTO pembayaran (ref_id, tanggal, nominal)
VALUES (?, CURDATE(), ?)
");
$stmt->bind_param("id", $id, $bayar);
$stmt->execute();


// ================================
// AUTO MASUKKAN KE TRANSAKSI
// ================================
$keterangan = "";

if($data['jenis'] == "utang"){
  // bayar utang -> pengeluaran -> beban
  $jenisTransaksi = "beban";
  $keterangan = "Pembayaran utang: " . $data['nama'];

} else {
  // terima piutang -> pemasukan -> penjualan
  $jenisTransaksi = "penjualan";
  $keterangan = "Penerimaan piutang: " . $data['nama'];
}

$stmt = $conn->prepare("
INSERT INTO transaksi (user_id, tanggal, jenis, nominal, keterangan)
VALUES (?, CURDATE(), ?, ?, ?)
");
$stmt->bind_param("isds", $user_id, $jenisTransaksi, $bayar, $keterangan);
$stmt->execute();


header("Location: utang.php");
exit;
?>