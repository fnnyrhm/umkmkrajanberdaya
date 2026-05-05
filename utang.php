<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.html");
  exit;
}

$user_id = $_SESSION['user_id'];

$dataUtang = $conn->query("
SELECT * FROM utang_piutang 
WHERE user_id=$user_id AND jenis='utang'
ORDER BY id DESC
");

$dataPiutang = $conn->query("
SELECT * FROM utang_piutang 
WHERE user_id=$user_id AND jenis='piutang'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Utang Piutang</title>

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
.badge-utg {
  background: #ffe2e2;
  color: #d33;
  padding: 4px 10px;
  border-radius: 8px;
  font-size: 12px;
}
.badge-piu {
  background: #e0f7ec;
  color: #0a7;
  padding: 4px 10px;
  border-radius: 8px;
  font-size: 12px;
}
</style>
</head>

<body class="bg-soft font-poppins">

<div class="max-w-6xl mx-auto p-6">

  <!-- HEADER -->
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold text-dark">
      Buku Utang & Piutang
    </h1>

    <a href="dashboard.php" class="text-sm text-primary">
      ← Kembali
    </a>
  </div>

  <!-- FORM -->
  <div class="card mb-6">

    <h2 class="text-lg font-semibold mb-4 text-primary">
      Tambah Data
    </h2>

    <form method="POST" action="tambah_utang.php" class="grid md:grid-cols-4 gap-3">

      <input type="text" name="nama" placeholder="Nama" class="input" required>

      <input type="date" name="tanggal" class="input" required>

      <input type="number" name="nominal" placeholder="Nominal" class="input" required>

      <select name="jenis" class="input">
        <option value="utang">Utang</option>
        <option value="piutang">Piutang</option>
      </select>

      <button class="md:col-span-4 bg-primary text-white py-2 rounded-lg hover:opacity-90">
        Simpan
      </button>

    </form>

  </div>

  <!-- TABEL -->
<!-- TABEL UTANG -->
<div class="card mb-6">

  <h2 class="text-lg font-semibold mb-4 text-primary">
    Daftar Utang
  </h2>

  <div class="overflow-x-auto">
    <table class="w-full text-sm">

      <thead>
        <tr class="bg-soft text-left">
          <th class="p-3">Nama</th>
          <th class="p-3">Tanggal</th>
          <th class="p-3">Sisa</th>
          <th class="p-3">Bayar</th>
          <th class="p-3">Aksi</th>
        </tr>
      </thead>

      <tbody>
      <?php while($row = $dataUtang->fetch_assoc()): ?>
        <tr class="border-b hover:bg-gray-50">

          <td class="p-3"><?= $row['nama'] ?></td>
          <td class="p-3"><?= $row['tanggal'] ?></td>

          <td class="p-3 font-semibold text-red-500">
            Rp <?= number_format($row['sisa']) ?>
          </td>

          <td class="p-3">
            <form method="POST" action="bayar.php" class="flex gap-2">

              <input type="hidden" name="id" value="<?= $row['id'] ?>">

              <input type="number" name="bayar" 
                placeholder="Rp" 
                class="input w-24 text-sm"
                required>

              <button class="bg-red-500 text-white px-3 rounded-lg text-sm hover:opacity-90">
                Bayar
              </button>

            </form>
          </td>

          <td class="p-3">
            <div class="flex gap-2">
              <a href="edit_utang.php?id=<?= $row['id'] ?>"
                 class="bg-amber-500 text-white px-3 py-1 rounded-lg text-sm hover:opacity-90">
                Edit
              </a>

              <a href="hapus_utang.php?id=<?= $row['id'] ?>"
                 onclick="return confirm('Yakin ingin menghapus data ini?')"
                 class="bg-red-500 text-white px-3 py-1 rounded-lg text-sm hover:opacity-90">
                Hapus
              </a>
            </div>
          </td>

        </tr>
      <?php endwhile; ?>
      </tbody>

    </table>
  </div>

</div>


<!-- TABEL PIUTANG -->
<div class="card">

  <h2 class="text-lg font-semibold mb-4 text-primary">
    Daftar Piutang
  </h2>

  <div class="overflow-x-auto">
    <table class="w-full text-sm">

      <thead>
        <tr class="bg-soft text-left">
          <th class="p-3">Nama</th>
          <th class="p-3">Tanggal</th>
          <th class="p-3">Sisa</th>
          <th class="p-3">Terima</th>
          <th class="p-3">Aksi</th>
        </tr>
      </thead>

      <tbody>
      <?php while($row = $dataPiutang->fetch_assoc()): ?>
        <tr class="border-b hover:bg-gray-50">

          <td class="p-3"><?= $row['nama'] ?></td>
          <td class="p-3"><?= $row['tanggal'] ?></td>

          <td class="p-3 font-semibold text-green-600">
            Rp <?= number_format($row['sisa']) ?>
          </td>

          <td class="p-3">
            <form method="POST" action="bayar.php" class="flex gap-2">

              <input type="hidden" name="id" value="<?= $row['id'] ?>">

              <input type="number" name="bayar" 
                placeholder="Rp" 
                class="input w-24 text-sm"
                required>

              <button class="bg-green-500 text-white px-3 rounded-lg text-sm hover:opacity-90">
                Terima
              </button>

            </form>
          </td>

          <td class="p-3">
            <div class="flex gap-2">
              <a href="edit_utang.php?id=<?= $row['id'] ?>"
                 class="bg-amber-500 text-white px-3 py-1 rounded-lg text-sm hover:opacity-90">
                Edit
              </a>

              <a href="hapus_utang.php?id=<?= $row['id'] ?>"
                 onclick="return confirm('Yakin ingin menghapus data ini?')"
                 class="bg-red-500 text-white px-3 py-1 rounded-lg text-sm hover:opacity-90">
                Hapus
              </a>
            </div>
          </td>

        </tr>
      <?php endwhile; ?>
      </tbody>

    </table>
  </div>

</div>

</body>
</html>