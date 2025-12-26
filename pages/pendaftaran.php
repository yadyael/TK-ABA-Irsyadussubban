<?php
include '../config/db.php';

// Cek status
$status = $conn->query("SELECT pendaftaran_aktif FROM pengaturan WHERE id = 1")->fetch_assoc()['pendaftaran_aktif'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pendaftaran TK ABA</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen flex flex-col">

<!-- Header -->
  <header class="bg-[#9ECAD6] shadow-md p-4 flex flex-col sm:flex-row justify-between items-center sm:items-center">
    <h1 class="text-2xl font-bold text-white">Pendaftaran</h1>
    <div class="mt-2 sm:mt-0">
      
    </div>
    <div class="mt-2 sm:mt-0">
      <a href="../index.php" class="text-[#748DAE] bg-[#F5CBCB] px-3 py-1 rounded-lg hover:bg-[#FFEAEA] transition">Kembali</a>
      <a href="../login.php" class="text-[#F5CBCB] bg-[#748DAE] px-3 py-1 rounded-lg hover:bg-[#FFEAEA] transition">Masuk Sebagai Admin</a>
    </div>
  </header>
<div class="bg-white min-h-screen flex flex-col justify-center items-center text-center">
    <h1 class="text-3xl font-bold text-[#748DAE] mb-6">Pendaftaran Siswa Baru</h1>
  <p class="text-gray-600 mb-8 max-w-md">Silakan klik tombol di bawah untuk mengisi formulir pendaftaran melalui Google Form.</p>

  <button 
    onclick="window.open('https://docs.google.com/forms/d/e/1FAIpQLScBXcFDpQjOhf6a-t96nza1L9mjFhD0Ex4rdGl1iSMyzZW8rA/viewform?usp=sharing&ouid=101398423305633348270', '_blank')" 
    <?php echo !$status ? 'disabled' : ''; ?>
    class="px-8 py-4 text-lg rounded-xl font-semibold 
    <?php echo $status 
      ? 'bg-[#9ECAD6] hover:bg-[#748DAE] text-white cursor-pointer' 
      : 'bg-gray-300 text-gray-500 cursor-not-allowed'; ?> 
    transition">
    <?php echo $status ? 'Daftar Sekarang' : 'Pendaftaran Ditutup'; ?>
  </button>

  <p class="mt-6 text-gray-500 text-sm">*Tombol akan aktif jika admin membuka pendaftaran.</p>
</div>
</body>
</html>
