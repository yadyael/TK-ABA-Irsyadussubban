<?php
include '../config/db.php';
session_start();

// Ambil hanya kolom yang dibutuhkan (lebih ringan & aman)
$query = "SELECT id_guru, nama_guru, kelas, tahun_mengajar, foto_guru 
          FROM guru ORDER BY id_guru DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Guru - TK ABA III</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFEAEA] min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-[#9ECAD6] shadow-md p-4 flex flex-col sm:flex-row justify-between items-center">
    <h1 class="text-2xl font-bold text-white">Daftar Guru</h1>
    <div class="mt-2 sm:mt-0">
      <a href="../index.php" class="text-[#748DAE] bg-[#F5CBCB] px-3 py-1 rounded-lg hover:bg-[#FFEAEA] transition">Kembali</a>
    </div>
  </header>

  <main class="flex-grow max-w-5xl mx-auto p-6">
    <h2 class="text-xl font-bold mb-6 text-[#748DAE] text-center">
      Daftar Guru TK ABA III Irsyadussyubban
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
      <?php 
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

          // fallback foto jika kosong
          $foto = !empty($row['foto_guru']) ? $row['foto_guru'] : 'default.png';

          echo "
            <div class='bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300'>
              <img src='../uploads/{$foto}' 
                  alt='Foto Guru' 
                  class='w-48 h-48 object-cover rounded-full border-4 border-[#9ECAD6] mb-6 shadow-md'>
              <h3 class='text-2xl font-bold text-[#748DAE] mb-3'>{$row['nama_guru']}</h3>
              <p class='text-[#748DAE] text-lg mb-1'>
                <span class='font-semibold'>Kelas:</span> {$row['kelas']}
              </p>
              <p class='text-[#748DAE] text-lg'>
                <span class='font-semibold'>Tahun Mengajar:</span> {$row['tahun_mengajar']}
              </p>
            </div>
          ";
        }
      } else {
        echo "<p class='col-span-2 text-center text-[#748DAE] text-lg'>Belum ada data guru.</p>";
      }
      ?>
    </div>
  </main>

</body>
</html>