<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';
$status = $conn->query("SELECT pendaftaran_aktif FROM pengaturan WHERE id = 1")->fetch_assoc()['pendaftaran_aktif'];

// Toggle status
if (isset($_POST['toggle'])) {
$new_status = $status ? 0 : 1;
$conn->query("UPDATE pengaturan SET pendaftaran_aktif = $new_status WHERE id = 1");
header("Location: dashboard.php");
exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - TK ABA</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5CBCB]/20 min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-[#9ECAD6] shadow-md p-4 flex flex-col sm:flex-row justify-between items-center gap-2 sm:gap-0">
    <h1 class="text-2xl font-bold text-white text-center sm:text-left">Admin TK ABA III Irsyadussyubban</h1>
    <div class="text-white font-medium">
      <a href="../logout.php" class="mt-2 sm:mt-0 bg-[#F5CBCB] text-[#748DAE] px-3 py-1 rounded-lg hover:bg-[#FFEAEA] transition">
        Logout
      </a>
    </div>
  </header>


  <!-- Main Content -->
  <main class="flex-grow p-6 max-w-5xl mx-auto">
    <!-- <h3 class="text-2xl font-bold text-[#9ECAD6]">Halo,  </h3> -->
    <h2 class="text-3xl font-bold text-[#748DAE] mb-6">Selamat Datang, Admin <?= htmlspecialchars($_SESSION['admin']); ?> </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <!-- Card: Data Guru -->
      <a href="data_guru.php" class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition">
        <h3 class="text-xl font-semibold text-[#748DAE] mb-2">Data Guru</h3>
        <p class="text-gray-600 text-sm">Lihat dan kelola data guru TK.</p>
      </a>

      <!-- Card: Data Kelas -->
      <a href="data_kelas.php" class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition">
        <h3 class="text-xl font-semibold text-[#748DAE] mb-2">Kelas</h3>
        <p class="text-gray-600 text-sm">Kelola Kelas, tahun ajaran, dan foto kelas.</p>
      </a>

      <!-- Card: Data Siswa -->
      <a href="data_siswa.php" class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition">
        <h3 class="text-xl font-semibold text-[#748DAE] mb-2">Data Siswa</h3>
        <p class="text-gray-600 text-sm">Kelola daftar siswa dan kelasnya.</p>
      </a>

      <!-- Card: Berita -->
      <a href="data_berita.php" class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition">
        <h3 class="text-xl font-semibold text-[#748DAE] mb-2">Berita & Galeri</h3>
        <p class="text-gray-600 text-sm">Tambahkan atau ubah berita dan galeri TK.</p>
      </a>

      <!-- Card: Laporan -->
      <button onclick="openPopup()" 
        class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition w-full text-left">
        <h3 class="text-xl font-semibold text-[#748DAE] mb-2">Laporan</h3>
        <p class="text-gray-600 text-sm">Cetak atau lihat laporan data guru dan siswa.</p>
      </button>


    </div>
  </main>

  <main class="flex-grow max-w-xl mx-auto p-6 text-center">
    <h2 class="text-2xl font-bold text-[#748DAE] mb-6">Kontrol Pendaftaran</h2>
    <form method="POST">
      <button name="toggle" 
        class="px-6 py-3 rounded-xl text-white font-semibold 
        <?php echo $status ? 'bg-red-500 hover:bg-red-600' : 'bg-blue-200 hover:bg-blue-500'; ?> 
        transition">
        <?php echo $status ? 'Nonaktifkan Pendaftaran' : 'Aktifkan Pendaftaran'; ?>
      </button>
    </form>

    <p class="mt-6 text-gray-700">
      Status saat ini: 
      <span class="font-semibold <?php echo $status ? 'text-green-600' : 'text-red-600'; ?>">
        <?php echo $status ? 'AKTIF' : 'NONAKTIF'; ?>
      </span>
    </p>
  </main>

  <!-- Footer -->
  <footer class="bg-[#9ECAD6] text-white text-center py-3 mt-8">
    &copy; <?= date("Y"); ?> TK ABA III Irsyadussyubban
  </footer>

  <!-- Overlay -->
  <div id="popup"
    class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 px-4">

    <!-- Popup -->
    <div class="bg-white rounded-2xl p-8 max-w-sm w-full shadow-xl animate-fadeIn">

      <h2 class="text-2xl font-bold text-[#748DAE] mb-4 text-center">
        Pilih Jenis Laporan
      </h2>

      <div class="grid gap-4">

        <!-- Laporan Guru -->
        <a href="laporan_data-guru.php"
          class="bg-[#9ECAD6] text-white px-4 py-3 rounded-xl text-center font-semibold hover:bg-[#7FB8C5] transition">
          Laporan Data Guru
        </a>

        <!-- Laporan Siswa -->
        <a href="laporan_data-siswa.php"
          class="bg-[#9ECAD6] text-white px-4 py-3 rounded-xl text-center font-semibold hover:bg-[#7FB8C5] transition">
          Laporan Data Siswa
        </a>

      <!-- Close Button -->
      <button onclick="closePopup()" 
        class="mt-6 w-full text-center text-[#748DAE] font-semibold hover:text-[#4c617a]">
        Tutup
      </button>

    </div>
  </div>

  <!-- Animasi -->
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }
    .animate-fadeIn { animation: fadeIn 0.25s ease-out; }
  </style>

  <script>
    function openPopup() {
      document.getElementById("popup").classList.remove("hidden");
    }
    function closePopup() {
      document.getElementById("popup").classList.add("hidden");
    }
  </script>


</body>
</html>
