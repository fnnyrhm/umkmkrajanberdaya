<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
  header("Location: index.html");
  exit;
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM utang_piutang WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if(!$data){
  die("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Utang Piutang</title>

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

<div class="max-w-4xl mx-auto p-6">

  <div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold text-dark">
      Edit Data Utang / Piutang
    </h1>

    <a href="utang.php" class="text-sm text-primary">
      ← Kembali
    </a>
  </div>

  <div class="card">

    <form method="POST" action="update_utang.php" class="grid md:grid-cols-2 gap-4">

      <input type="hidden" name="id" value="<?= $data['id'] ?>">

      <div>
        <label class="text-sm text-gray-600">Nama</label>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" class="input" required>
      </div>

      <div>
        <label class="text-sm text-gray-600">Tanggal</label>
        <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" class="input" required>
      </div>

      <div>
        <label class="text-sm text-gray-600">Jenis</label>
        <select name="jenis" class="input">
          <option value="utang" <?= $data['jenis']=="utang" ? "selected" : "" ?>>Utang</option>
          <option value="piutang" <?= $data['jenis']=="piutang" ? "selected" : "" ?>>Piutang</option>
        </select>
      </div>

      <div>
        <label class="text-sm text-gray-600">Nominal Awal</label>
        <input type="number" name="nominal" value="<?= $data['nominal'] ?>" class="input" required>
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-gray-600">Sisa</label>
        <input type="number" name="sisa" value="<?= $data['sisa'] ?>" class="input" required>
      </div>

      <button class="md:col-span-2 bg-primary text-white py-2 rounded-lg hover:opacity-90">
        Update Data
      </button>

    </form>

  </div>

</div>

</body>
</html>