<?php
include "config.php";

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$data = $conn->query("
  SELECT * FROM transaksi 
  WHERE id=$id AND user_id=$user_id
")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Transaksi</title>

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

<div class="max-w-xl mx-auto p-6">

  <!-- HEADER -->
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold text-dark">
      Edit Transaksi
    </h1>

    <a href="transaksi.php" class="text-sm text-primary">
      ← Kembali
    </a>
  </div>

  <!-- CARD FORM -->
  <div class="card">

    <form method="POST" action="update_transaksi.php" class="space-y-4">

      <input type="hidden" name="id" value="<?= $data['id'] ?>">

      <div>
        <label class="text-sm">Tanggal</label>
        <input type="date" name="tanggal" 
               value="<?= $data['tanggal'] ?>" 
               class="input" required>
      </div>

      <div>
        <label class="text-sm">Deskripsi</label>
        <input type="text" name="deskripsi" 
               value="<?= $data['deskripsi'] ?>" 
               class="input">
      </div>

      <div>
        <label class="text-sm">Nominal</label>
        <input type="number" name="nominal" 
               value="<?= $data['nominal'] ?>" 
               class="input" required>
      </div>

      <button class="w-full bg-primary text-white py-2 rounded-lg hover:opacity-90">
        Update Transaksi
      </button>

    </form>

  </div>

</div>

</body>
</html>