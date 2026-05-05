<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.html");
  exit;
}

$user_id = $_SESSION['user_id'];

// ambil data aset
$data = $conn->query("SELECT * FROM aset WHERE user_id=$user_id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Aset Usaha</title>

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

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
.card {
  background: white;
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
.input {
  border: 1px solid #ddd;
  border-radius: 10px;
  padding: 10px;
  width: 100%;
}
.input:focus {
  outline: none;
  border-color: #6D9773;
}
</style>
</head>

<body class="bg-soft font-poppins">

<div class="max-w-5xl mx-auto p-6">

  <!-- HEADER -->
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold text-dark">
      Peralatan & Perlengkapan
    </h1>

    <a href="dashboard.php" class="text-sm text-primary">
      ← Kembali
    </a>
  </div>

  <!-- FORM -->
  <div class="card mb-6">

    <h2 class="text-lg font-semibold mb-4 text-primary">
      Tambah Aset
    </h2>

    <form method="POST" action="tambah_aset.php" class="space-y-3">

      <div>
        <label class="text-sm">Nama Barang</label>
        <input type="text" name="nama" class="input" required>
      </div>

      <div>
        <label class="text-sm">Tanggal Beli</label>
        <input type="date" name="tanggal" class="input" required>
      </div>

      <div>
        <label class="text-sm">Harga</label>
        <input type="number" name="harga" class="input" required>
      </div>

      <button class="w-full bg-primary text-white py-2 rounded-lg hover:opacity-90">
        Simpan Aset
      </button>

    </form>

  </div>

  <!-- TABEL -->
  <div class="card">

    <h2 class="text-lg font-semibold mb-4 text-primary">
      Daftar Aset
    </h2>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">

        <thead>
          <tr class="bg-soft text-left">
            <th class="p-3">Nama</th>
            <th class="p-3">Tanggal</th>
            <th class="p-3">Harga</th>
            <th class="p-3">Status</th>
            <th class="p-3">Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php while($row = $data->fetch_assoc()): ?>
          <tr class="border-b hover:bg-gray-50">

            <td class="p-3"><?= $row['nama'] ?></td>

            <td class="p-3"><?= $row['tanggal'] ?></td>

            <td class="p-3 text-primary font-semibold">
              Rp <?= number_format($row['harga']) ?>
            </td>

            <td class="p-3">
              <a href="toggle_aset.php?id=<?= $row['id'] ?>"
                 class="inline-flex items-center w-14 h-7 rounded-full p-1 transition
                 <?= $row['status'] == 1 ? 'bg-green-500 justify-end' : 'bg-gray-300 justify-start' ?>">
                <span class="w-5 h-5 bg-white rounded-full shadow"></span>
              </a>
            </td>

            <td class="p-3">
              <a href="hapus_aset.php?id=<?= $row['id'] ?>"
                 onclick="return confirm('Yakin ingin menghapus aset ini?')"
                 class="bg-red-500 text-white px-3 py-1 rounded-lg text-sm hover:opacity-90">
                Hapus
              </a>
            </td>

          </tr>
          <?php endwhile; ?>
        </tbody>

      </table>
    </div>

  </div>

</div>

</body>
</html>