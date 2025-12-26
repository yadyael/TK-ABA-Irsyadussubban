<?php
include '../config/db.php';

// Ambil semua jenis berita
$jenis_result = $conn->query("SELECT DISTINCT jenis_berita FROM berita ORDER BY jenis_berita ASC");
$jenis_list = [];
while ($row = $jenis_result->fetch_assoc()) {
  $jenis_list[] = $row['jenis_berita'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Berita & Kegiatan - TK ABA III</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-[#9ECAD6] shadow-md p-4 flex flex-col sm:flex-row justify-between items-center sm:items-center">
    <h1 class="text-2xl font-bold text-white">Berita & Kegiatan</h1>
    <div class="mt-2 sm:mt-0">
      <a href="../index.php" class="text-[#748DAE] bg-[#F5CBCB] px-3 py-1 rounded-lg hover:bg-[#FFEAEA] transition">Kembali</a>
    </div>
  </header>

  <main class="flex-grow max-w-6xl mx-auto p-6">
    <h2 class="text-3xl font-bold text-[#748DAE] mb-10 text-center">Berita & Kegiatan</h2>

    <?php 
    if (count($jenis_list) > 0) {
      foreach ($jenis_list as $jenis) {
        echo "<h3 class='text-2xl font-semibold text-[#F28DB2] mb-6 border-b-2 border-[#9ECAD6] pb-2'>$jenis</h3>";

        $result = $conn->query("SELECT * FROM berita WHERE jenis_berita='$jenis' ORDER BY tanggal DESC");

        echo "<div class='grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-12'>";
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $isi_singkat = substr(strip_tags($row['isi_berita']), 0, 120) . '...';
            echo "
            <div class='bg-white border border-[#9ECAD6] rounded-2xl shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden'>
              <div class='h-48 overflow-hidden'>
                <img src='../uploads/{$row['foto_berita']}' alt='Foto Berita' class='w-full h-full object-cover'>
              </div>
              <div class='p-5'>
                <h4 class='text-xl font-bold text-[#748DAE] mb-2'>{$row['judul_berita']}</h4>
                <p class='text-gray-600 text-sm mb-3 leading-relaxed'>$isi_singkat</p>
                <div class='flex justify-between items-center text-sm text-[#748DAE]'>
                  <span>".date('d M Y', strtotime($row['tanggal']))."</span>
                  <button 
                    class='text-[#9ECAD6] font-semibold hover:text-[#748DAE]' 
                    onclick='openModal(".json_encode($row).")'>
                    Selengkapnya →
                  </button>
                </div>
              </div>
            </div>
            ";
          }
        } else {
          echo "<p class='text-[#748DAE] text-center col-span-3'>Belum ada berita untuk kategori ini.</p>";
        }
        echo "</div>";
      }
    } else {
      echo "<p class='text-center text-[#748DAE] text-lg'>Belum ada berita yang ditambahkan.</p>";
    }
    ?>
  </main>

  <!-- Modal Popup -->
  <div id="modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-lg max-w-2xl w-full mx-4 overflow-hidden relative">
      <button onclick="closeModal()" class="absolute top-3 right-3 bg-[#F28DB2] text-white rounded-full px-3 py-1 hover:bg-[#748DAE] transition">
        ✕
      </button>
      <img id="modalFoto" src="" alt="Foto Berita" class="w-full h-64 object-cover">
      <div class="p-6">
        <h3 id="modalJudul" class="text-2xl font-bold text-[#748DAE] mb-3"></h3>
        <p id="modalTanggal" class="text-sm text-gray-500 mb-4"></p>
        <p id="modalIsi" class="text-gray-700 leading-relaxed"></p>
      </div>
    </div>
  </div>

  <!-- Script Modal -->
  <script>
    function openModal(data) {
      document.getElementById('modal').classList.remove('hidden');
      document.getElementById('modalFoto').src = '../uploads/' + data.foto_berita;
      document.getElementById('modalJudul').textContent = data.judul_berita;
      document.getElementById('modalTanggal').textContent = new Date(data.tanggal).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric'
      });
      document.getElementById('modalIsi').innerHTML = data.isi_berita;
    }

    function closeModal() {
      document.getElementById('modal').classList.add('hidden');
    }

    // Tutup modal kalau klik di luar kotak
    window.onclick = function(event) {
      const modal = document.getElementById('modal');
      if (event.target === modal) closeModal();
    }
  </script>

</body>
</html>
