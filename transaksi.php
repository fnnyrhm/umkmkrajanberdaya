<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.php");
  exit;
}

$user_id = $_SESSION['user_id'];

// RIWAYAT
$data = $conn->query("
  SELECT * FROM transaksi 
  WHERE user_id=$user_id 
  ORDER BY tanggal DESC, id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
.card { background:white; padding:20px; border-radius:16px; box-shadow:0 4px 12px rgba(0,0,0,0.05);}
.btn { padding:16px; border-radius:14px; background:white; box-shadow:0 3px 10px rgba(0,0,0,0.05); cursor:pointer;}
.input { width:100%; padding:10px; border:1px solid #ddd; border-radius:10px;}
</style>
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
</head>

<body class="bg-soft font-poppins">
  
<div class="max-w-4xl mx-auto p-6">

  <!-- HEADER -->
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold">Catat Transaksi</h1>
    <a href="dashboard.php" class="text-sm text-blue-600">← Kembali</a>
  </div>

<!-- MENU UTAMA -->
<div class="grid grid-cols-2 gap-4 mb-6">

  <div onclick="openForm('masuk')" id="btnMasuk"
    class="btn text-center transition py-6 rounded-xl">
    💰 Uang Masuk
  </div>

  <div onclick="openForm('keluar')" id="btnKeluar"
    class="btn text-center transition py-6 rounded-xl">
    💸 Uang Keluar
  </div>

</div>

  <!-- FORM UANG MASUK -->
  <div id="formMasuk" class="card hidden mb-6">
<h2 class="font-semibold mb-4 text-[#6D9773]">
  Form Uang Masuk
</h2>

    <form method="POST" action="tambah_transaksi.php" class="space-y-3">
      <input type="hidden" name="tipe" value="masuk">

      <input type="date" name="tanggal" class="input" required>

      <select name="kategori" class="input" required>
        <option>Jual Tahu Putih</option>
        <option>Jual Tahu Takwa</option>
        <option>Jual Tahu Pong</option>
        <option>Jual Tempe</option>
        <option>Jual Ampas Tahu</option>
        <option>Lain-lain</option>
      </select>

      <input type="number" name="nominal" class="input" placeholder="Nominal" required>

      <input type="text" name="keterangan" class="input" placeholder="Keterangan">

<button class="bg-[#6D9773] text-white w-full py-2 rounded-lg hover:opacity-90 transition">        Simpan
      </button>
    </form>
  </div>

  <!-- FORM UANG KELUAR -->
  <div id="formKeluar" class="card hidden mb-6">
<h2 class="font-semibold mb-4 text-[#D9534F]">
  Form Uang Keluar
</h2>

    <form method="POST" action="tambah_transaksi.php" class="space-y-3">
      <input type="hidden" name="tipe" value="keluar">

      <input type="date" name="tanggal" class="input" required>

      <select name="kategori" class="input" required>
        <option>Beli Bahan Baku</option>
        <option>Bayar Gaji</option>
        <option>Bayar Listrik & Air</option>
        <option>Bayar Sewa</option>
        <option>Lain-lain</option>
      </select>

      <input type="number" name="nominal" class="input" placeholder="Nominal" required>

      <input type="text" name="keterangan" class="input" placeholder="Keterangan">

<button class="bg-[#D9534F] text-white w-full py-2 rounded-lg hover:opacity-90 transition">        Simpan
      </button>
    </form>
  </div>

</div>

<!-- RIWAYAT -->
<div class="max-w-4xl mx-auto p-6">

  <div class="card">
    <h2 class="font-semibold mb-4">Riwayat Transaksi</h2>

    <table class="w-full text-sm">
      <thead>
        <tr class="border-b">
          <th class="text-left py-2">Tanggal</th>
          <th class="text-left py-2">Jenis</th>
          <th class="text-left py-2">Nominal</th>
          <th class="text-left py-2">Keterangan</th>
          <th class="text-left py-2">Aksi</th>
        </tr>
      </thead>

      <tbody>
        <?php while($row = $data->fetch_assoc()): ?>
        <tr class="border-b">
          <td class="py-2"><?= $row['tanggal'] ?></td>

          <td class="py-2">
            <?= $row['jenis'] ?>
          </td>

          <td class="py-2">
            Rp <?= number_format($row['nominal']) ?>
          </td>

          <td class="py-2">
            <?= $row['deskripsi'] ?>
          </td>

          <!-- AKSI -->
          <td class="py-2 flex gap-3">

            <a href="edit_transaksi.php?id=<?= $row['id'] ?>" 
               class="text-blue-500 hover:underline">
              Edit
            </a>

            <a href="hapus_transaksi.php?id=<?= $row['id'] ?>" 
               onclick="return confirm('Yakin mau hapus transaksi ini?')"
               class="text-red-500 hover:underline">
              Hapus
            </a>

          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</div>

<script>
function openForm(type){

  // reset form
  document.getElementById('formMasuk').classList.add('hidden');
  document.getElementById('formKeluar').classList.add('hidden');

  // reset tombol
  document.getElementById('btnMasuk').classList.remove('active-masuk');
  document.getElementById('btnKeluar').classList.remove('active-keluar');

  if(type === 'masuk'){
    document.getElementById('formMasuk').classList.remove('hidden');
    document.getElementById('btnMasuk').classList.add('active-masuk');
  } 
  else {
    document.getElementById('formKeluar').classList.remove('hidden');
    document.getElementById('btnKeluar').classList.add('active-keluar');
  }
}
</script>

<style>
.active-masuk {
  background: #6D9773;
  color: white;
}

.active-keluar {
  background: #D9534F;
  color: white;
}

.btn {
  transition: all 0.2s ease;
}
.card {
  background: #ffffff;
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.input:focus {
  border-color: #6D9773;
  box-shadow: 0 0 0 2px rgba(109,151,115,0.15);
}
</style>

</body>
</html>