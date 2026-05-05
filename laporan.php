<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.html");
  exit;
}

$user_id = $_SESSION['user_id'];

// filter
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// =====================
// LABA RUGI
// =====================
$pemasukan = $conn->query("
SELECT SUM(nominal) as total FROM transaksi 
WHERE user_id=$user_id 
AND jenis='penjualan'
AND MONTH(tanggal)=$bulan AND YEAR(tanggal)=$tahun
")->fetch_assoc()['total'] ?? 0;

$beban = $conn->query("
SELECT SUM(nominal) as total FROM transaksi 
WHERE user_id=$user_id 
AND jenis IN ('pembelian','beban')
AND MONTH(tanggal)=$bulan AND YEAR(tanggal)=$tahun
")->fetch_assoc()['total'] ?? 0;

$laba = $pemasukan - $beban;

// =====================
// NERACA
// =====================
$kas = $conn->query("
SELECT 
  SUM(CASE WHEN jenis='penjualan' THEN nominal ELSE 0 END) -
  SUM(CASE WHEN jenis IN ('pembelian','beban') THEN nominal ELSE 0 END)
  AS kas
FROM transaksi
WHERE user_id=$user_id
")->fetch_assoc()['kas'] ?? 0;

$aset = $conn->query("
SELECT SUM(harga) as total FROM aset 
WHERE user_id=$user_id AND status=1
")->fetch_assoc()['total'] ?? 0;

$piutang = $conn->query("
SELECT SUM(sisa) as total FROM utang_piutang 
WHERE user_id=$user_id AND jenis='piutang'
")->fetch_assoc()['total'] ?? 0;

$utang = $conn->query("
SELECT SUM(sisa) as total FROM utang_piutang 
WHERE user_id=$user_id AND jenis='utang'
")->fetch_assoc()['total'] ?? 0;

$total_aset = $kas + $aset + $piutang;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Laporan Keuangan</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#5F7C6A',
          secondary: '#A7C957',
          soft: '#F4F7F5',
          accent: '#E9F5DB'
        },
        fontFamily: {
          poppins: ['Poppins', 'sans-serif']
        }
      }
    }
  }
  </script>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-soft font-poppins">

<div class="max-w-6xl mx-auto p-6">

  <!-- HEADER -->
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-primary">
      Laporan Keuangan
    </h1>

    <a href="dashboard.php" class="text-sm text-gray-500 hover:text-primary">
      ← Kembali
    </a>
  </div>

  <!-- FILTER -->
  <form method="GET" class="mb-6 flex flex-wrap gap-3 items-center">

    <input type="number" name="bulan" value="<?= $bulan ?>"
      class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary outline-none"
      placeholder="Bulan">

    <input type="number" name="tahun" value="<?= $tahun ?>"
      class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary outline-none"
      placeholder="Tahun">

    <button class="bg-primary text-white px-5 py-2 rounded-lg shadow hover:bg-[#4e6a59] transition">
      Filter
    </button>

    <a href="export_excel.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
       class="bg-secondary text-white px-5 py-2 rounded-lg shadow hover:opacity-90 transition">
       Download Excel
    </a>

  </form>

  <!-- GRID -->
  <div class="grid md:grid-cols-2 gap-6">

    <!-- LABA RUGI -->
    <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">

      <h2 class="text-lg font-semibold text-primary mb-4">
        Laba Rugi
      </h2>

      <div class="space-y-2 text-sm">
        <div class="flex justify-between">
          <span>Pendapatan</span>
          <span class="text-green-600 font-semibold">
            Rp <?= number_format($pemasukan) ?>
          </span>
        </div>

        <div class="flex justify-between">
          <span>Beban</span>
          <span class="text-red-500 font-semibold">
            Rp <?= number_format($beban) ?>
          </span>
        </div>

        <hr>

        <div class="flex justify-between font-bold text-base">
          <span>Laba Bersih</span>
          <span class="text-primary">
            Rp <?= number_format($laba) ?>
          </span>
        </div>
      </div>

    </div>

    <!-- NERACA -->
    <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">

      <h2 class="text-lg font-semibold text-primary mb-4">
        Neraca
      </h2>

      <!-- ASET -->
      <div class="mb-4">
        <h3 class="font-semibold text-gray-700 mb-2">Aset</h3>

        <div class="space-y-1 text-sm">
          <div class="flex justify-between">
            <span>Kas</span>
            <span>Rp <?= number_format($kas) ?></span>
          </div>

          <div class="flex justify-between">
            <span>Peralatan</span>
            <span>Rp <?= number_format($aset) ?></span>
          </div>

          <div class="flex justify-between">
            <span>Piutang</span>
            <span>Rp <?= number_format($piutang) ?></span>
          </div>
        </div>
      </div>

      <hr class="my-3">

      <!-- KEWAJIBAN -->
      <div>
        <h3 class="font-semibold text-gray-700 mb-2">Kewajiban</h3>

        <div class="flex justify-between text-sm">
          <span>Utang</span>
          <span>Rp <?= number_format($utang) ?></span>
        </div>
      </div>

      <hr class="my-3">

      <!-- TOTAL -->
      <div class="flex justify-between font-bold text-base text-primary">
        <span>Total Aset</span>
        <span>Rp <?= number_format($total_aset) ?></span>
      </div>

    </div>

  </div>

</div>

</body>
</html>