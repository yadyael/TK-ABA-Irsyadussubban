<?php
include '../config/db.php';
session_start();

// Handle insert
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_kelas = $_POST['nama_kelas'];
  $tahun_ajaran = $_POST['tahun_ajaran'];

  // Upload foto (pakai gaya seperti data guru)
  $foto_kelas = '';
  if (!empty($_FILES['foto_kelas']['name'])) {
      $targetDir = "../uploads/";
      $foto_kelas = basename($_FILES['foto_kelas']['name']);
      $targetFile = $targetDir . $foto_kelas;
      move_uploaded_file($_FILES['foto_kelas']['tmp_name'], $targetFile);
  }

  // Insert data kelas ke database
  $query = "INSERT INTO kelas (nama_kelas, tahun_ajaran, foto_kelas) VALUES (?, ?, ?)";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("sss", $nama_kelas, $tahun_ajaran, $foto_kelas);

  if ($stmt->execute()) {
      $message = "Data kelas berhasil ditambahkan!";
  } else {
      $message = "Gagal menambahkan data kelas.";
  }
}

// Ambil data kelas
$result = $conn->query("SELECT * FROM kelas ORDER BY id_kelas DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Kelas - Admin TK ABA</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFEAEA] min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-[#9ECAD6] shadow-md p-4 flex flex-col sm:flex-row justify-between items-center sm:items-center">
    <h1 class="text-2xl font-bold text-white">Data Kelas</h1>
    <div class="mt-2 sm:mt-0">
      <a href="dashboard.php" class="text-[#748DAE] bg-[#F5CBCB] px-3 py-1 rounded-lg hover:bg-[#FFEAEA] transition">Kembali</a>
    </div>
  </header>

  <main class="flex-grow max-w-4xl mx-auto p-6">
    
    <!-- Alert -->
    <?php if ($message): ?>
      <div id="alert" class="mb-4 p-3 rounded-lg text-center font-medium text-white <?php echo (strpos($message, 'berhasil') !== false) ? 'bg-green-500' : 'bg-red-500'; ?>">
        <?= $message; ?>
      </div>
    <?php endif; ?>

    <!-- Form Input -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
      <h2 class="text-xl font-bold mb-4 text-[#748DAE]">Tambah Data Kelas</h2>
      <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-[#748DAE] font-semibold mb-1">Nama Kelas</label>
          <select name="nama_kelas" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#9ECAD6]">
            <option value="">Pilih Kelas</option>
            <option value="TK A">TK A</option>
            <option value="TK B">TK B</option>
          </select>
        </div>

        <div>
          <label class="block text-[#748DAE] font-semibold mb-1">Tahun Ajaran</label>
          <input type="text" name="tahun_ajaran" placeholder="contoh: 2024/2025" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#9ECAD6]">
        </div>

        <div class="sm:col-span-2">
          <label class="block text-[#748DAE] font-semibold mb-1">Foto Kelas</label>
          <input type="file" name="foto_kelas" accept="image/*" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#9ECAD6]">
        </div>

        <div class="sm:col-span-2 text-center mt-4">
          <button type="submit" class="bg-blue-400 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition">Tambah Kelas</button>
        </div>
      </form>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white p-6 rounded-lg shadow-md">
      <h2 class="text-xl font-bold mb-4 text-[#748DAE]">Daftar Kelas</h2>
      <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 text-center">
          <thead class="bg-[#9ECAD6] text-white">
            <tr>
              <th class="p-2">No</th>
              <th class="p-2">Nama Kelas</th>
              <th class="p-2">Tahun Ajaran</th>
              <th class="p-2">Foto</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            while ($row = $result->fetch_assoc()) {
              echo "<tr class='border-t'>";
              echo "<td class='p-2'>{$no}</td>";
              echo "<td class='p-2'>{$row['nama_kelas']}</td>";
              echo "<td class='p-2'>{$row['tahun_ajaran']}</td>";
              echo "<td class='p-2'><img src='../uploads/{$row['foto_kelas']}' alt='Foto Kelas' class='w-20 h-20 object-cover mx-auto rounded-lg'></td>";
              echo "</tr>";
              $no++;
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script>
    // Alert auto-hide after 3 seconds
    setTimeout(() => {
      const alert = document.getElementById('alert');
      if (alert) alert.style.display = 'none';
    }, 3000);
  </script>
</body>
</html>
