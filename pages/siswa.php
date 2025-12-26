<?php
include '../config/db.php';
session_start();

// Ambil data siswa dengan join ke tabel kelas
$query = "
  SELECT s.*, k.nama_kelas, k.tahun_ajaran, k.foto_kelas
  FROM siswa s
  LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
  ORDER BY k.nama_kelas, s.nama_panggilan
";
$result = $conn->query($query);

// Kelompokkan siswa berdasarkan kelas
$siswa_per_kelas = [];
while ($row = $result->fetch_assoc()) {
  $kelas = $row['nama_kelas'];
  $siswa_per_kelas[$kelas]['info'] = [
    'nama_kelas' => $row['nama_kelas'],
    'tahun_ajaran' => $row['tahun_ajaran'],
    'foto_kelas' => $row['foto_kelas']
  ];
  $siswa_per_kelas[$kelas]['siswa'][] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Siswa - TK ABA III</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFEAEA] min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-[#9ECAD6] shadow-md p-4 flex flex-col sm:flex-row justify-between items-center">
    <h1 class="text-2xl font-bold text-white">Daftar Siswa</h1>
    <div class="mt-2 sm:mt-0">
      <a href="../index.php" class="text-[#748DAE] bg-[#F5CBCB] px-3 py-1 rounded-lg hover:bg-[#FFEAEA] transition">Kembali</a>
    </div>
  </header>

  <!-- Konten Utama -->
  <main class="flex-grow max-w-6xl mx-auto p-6">
    <h2 class="text-xl font-bold mb-8 text-[#748DAE] text-center">Daftar Siswa TK ABA III Irsyadussyubban</h2>

    <div class="flex flex-col gap-10">
      <?php 
      if (!empty($siswa_per_kelas)) {
        foreach ($siswa_per_kelas as $kelas => $data) {
          $info = $data['info'];
          $siswas = $data['siswa'];
          echo "
          <div class='bg-white rounded-3xl shadow-lg p-6 hover:shadow-xl transition-all duration-300'>
            <div class='flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6'>
              <div>
                <h3 class='text-2xl font-bold text-[#748DAE]'>{$info['nama_kelas']}</h3>
                <p class='text-[#748DAE]'>Tahun Ajaran: {$info['tahun_ajaran']}</p>
              </div>
              <div class='mt-4 sm:mt-0'>
                <img src='../uploads/{$info['foto_kelas']}' alt='Foto Kelas' 
                  class='w-full sm:w-64 h-40 object-cover rounded-2xl border-4 border-[#9ECAD6] shadow-md'>
              </div>
            </div>

            <div class='grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4'>
          ";

          foreach ($siswas as $s) {
            $bgColor = $s['gender'] === 'Perempuan' ? 'bg-pink-100 border-pink-300' : 'bg-blue-100 border-blue-300';
            $textColor = $s['gender'] === 'Perempuan' ? 'text-pink-700' : 'text-blue-700';

            echo "
              <div class='$bgColor border-2 rounded-2xl shadow-md p-4 text-center hover:shadow-lg hover:-translate-y-1 transition-transform duration-300'>
                <div class='w-16 h-16 mx-auto mb-2 rounded-full bg-white flex items-center justify-center border-4 " . ($s['gender'] === 'Perempuan' ? 'border-pink-200' : 'border-blue-200') . "'>
                  <span class='text-2xl font-bold $textColor'>" . strtoupper(substr($s['nama_panggilan'], 0, 1)) . "</span>
                </div>
                <p class='font-bold text-base $textColor mb-1'>{$s['nama_panggilan']}</p>
                <p class='text-sm text-[#748DAE]'>{$s['gender']}</p>
              </div>
            ";
          }

          echo "</div></div>";
        }
      } else {
        echo "<p class='text-center text-[#748DAE] text-lg'>Belum ada data siswa.</p>";
      }
      ?>
    </div>
  </main>

</body>
</html>
