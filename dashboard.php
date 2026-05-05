<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.html");
  exit;
}

$user_id = $_SESSION['user_id'];

// DATA
$pemasukan = $conn->query("
  SELECT SUM(nominal) as total FROM transaksi 
  WHERE user_id=$user_id AND jenis='penjualan'
")->fetch_assoc()['total'] ?? 0;

$pengeluaran = $conn->query("
  SELECT SUM(nominal) as total FROM transaksi 
  WHERE user_id=$user_id AND jenis IN ('pembelian','beban')
")->fetch_assoc()['total'] ?? 0;

$laba = $pemasukan - $pengeluaran;

// AMBIL NAMA USAHA
$user = $conn->query("SELECT nama_usaha FROM users WHERE id=$user_id")->fetch_assoc();
$nama_usaha = $user['nama_usaha'] ?? 'UMKM';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>

<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        primary: '#6D9773',
        accent: '#DDB892',
        soft: '#F4F1EC',
        dark: '#2F3E2C'
      },
      fontFamily: {
        poppins: ['Poppins', 'sans-serif']
      }
    }
  }
}
</script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.card {
  background: white;
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
</style>
</head>

<body class="bg-soft font-poppins">

<div class="max-w-6xl mx-auto p-6">

  <!-- HEADER -->
  <div class="flex justify-between items-center mb-8">
    <div>
      <h1 class="text-2xl font-bold text-dark">
        <?= $nama_usaha ?>
      </h1>
      <p class="text-sm text-gray-500">
        Pencatatan Keuangan
      </p>
    </div>

    <a href="logout.php" 
       class="px-4 py-2 bg-red-100 text-red-600 rounded-lg text-sm hover:bg-red-200">
       Keluar
    </a>
  </div>

  <!-- RINGKASAN -->
  <div class="grid md:grid-cols-3 gap-6">

    <!-- Pemasukan -->
    <div class="card border-l-4 border-green-500">
      <div class="flex justify-between items-center">
        <p class="text-sm text-gray-500">Pemasukan</p>
        <i class="fa fa-arrow-down text-green-500"></i>
      </div>
      <h2 class="text-2xl font-bold text-green-600 mt-2">
        Rp <?= number_format($pemasukan) ?>
      </h2>
    </div>

    <!-- Pengeluaran -->
    <div class="card border-l-4 border-red-500">
      <div class="flex justify-between items-center">
        <p class="text-sm text-gray-500">Pengeluaran</p>
        <i class="fa fa-arrow-up text-red-500"></i>
      </div>
      <h2 class="text-2xl font-bold text-red-500 mt-2">
        Rp <?= number_format($pengeluaran) ?>
      </h2>
    </div>

<!-- Laba -->
<div class="card border-l-4 border-amber-500">
  <div class="flex justify-between items-center">
    <p class="text-sm text-gray-500">Untung/Rugi</p>
    <i class="fa fa-chart-line text-amber-500"></i>
  </div>
  <h2 class="text-2xl font-bold text-amber-500 mt-2">
    Rp <?= number_format($laba) ?>
  </h2>
</div>

  </div>

  <!-- MENU -->
  <div class="mt-10 grid md:grid-cols-2 gap-6">

    <a href="transaksi.php" class="menu-card">
      <i class="fa fa-wallet text-primary text-xl"></i>
      <div>
        <h3>Catat Transaksi</h3>
        <p>Input pemasukan & pengeluaran</p>
      </div>
    </a>

    <a href="aset.php" class="menu-card">
      <i class="fa fa-tools text-primary text-xl"></i>
      <div>
        <h3>Peralatan Usaha</h3>
        <p>Kelola aset & perlengkapan</p>
      </div>
    </a>

    <a href="utang.php" class="menu-card">
      <i class="fa fa-hand-holding-dollar text-primary text-xl"></i>
      <div>
        <h3>Utang Piutang</h3>
        <p>Catat hutang & tagihan</p>
      </div>
    </a>

    <a href="laporan.php" class="menu-card">
      <i class="fa fa-file text-primary text-xl"></i>
      <div>
        <h3>Laporan Keuangan</h3>
        <p>Laba rugi & neraca</p>
      </div>
    </a>

  </div>

</div>

<style>
.menu-card {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 18px;
  border-radius: 16px;
  background: white;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
  transition: 0.2s;
}

.menu-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

.menu-card h3 {
  font-weight: 600;
}

.menu-card p {
  font-size: 12px;
  color: gray;
}
</style>

</body>
</html>