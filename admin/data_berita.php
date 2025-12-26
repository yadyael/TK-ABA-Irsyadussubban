<?php
include '../config/db.php';
session_start();

$message = '';

// === HANDLE INSERT / UPDATE ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_berita = $_POST['id_berita'] ?? '';
  $judul_berita = $_POST['judul_berita'];
  $isi_berita = $_POST['isi_berita'];
  $tanggal = $_POST['tanggal'];
  $jenis_berita = $_POST['jenis_berita'];

  // Upload file
  $foto_berita = '';
  if (!empty($_FILES['foto_berita']['name'])) {
      $target_dir = "../uploads/";
      if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
      $foto_name = time() . "_" . basename($_FILES['foto_berita']['name']);
      $target_file = $target_dir . $foto_name;
      move_uploaded_file($_FILES['foto_berita']['tmp_name'], $target_file);
      $foto_berita = $foto_name;
  }

  if ($id_berita) {
      // Update
      if ($foto_berita) {
          $query = "UPDATE berita SET judul_berita=?, isi_berita=?, tanggal=?, jenis_berita=?, foto_berita=? WHERE id_berita=?";
          $stmt = $conn->prepare($query);
          $stmt->bind_param("sssssi", $judul_berita, $isi_berita, $tanggal, $jenis_berita, $foto_berita, $id_berita);
      } else {
          $query = "UPDATE berita SET judul_berita=?, isi_berita=?, tanggal=?, jenis_berita=? WHERE id_berita=?";
          $stmt = $conn->prepare($query);
          $stmt->bind_param("ssssi", $judul_berita, $isi_berita, $tanggal, $jenis_berita, $id_berita);
      }
      $message = $stmt->execute() ? "Data berita berhasil diperbarui!" : "Gagal memperbarui data berita.";
  } else {
      // Insert
      $query = "INSERT INTO berita (judul_berita, isi_berita, tanggal, jenis_berita, foto_berita) VALUES (?, ?, ?, ?, ?)";
      $stmt = $conn->prepare($query);
      $stmt->bind_param("sssss", $judul_berita, $isi_berita, $tanggal, $jenis_berita, $foto_berita);
      $message = $stmt->execute() ? "Data berita berhasil ditambahkan!" : "Gagal menambahkan data berita.";
  }
}

// === HANDLE DELETE ===
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $conn->query("DELETE FROM berita WHERE id_berita=$id");
  $message = "Data berita berhasil dihapus!";
}

// === AMBIL DATA ===
$berita_result = $conn->query("SELECT * FROM berita ORDER BY id_berita DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Berita - Admin TK ABA</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FFEAEA] min-h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-[#9ECAD6] shadow-md p-4 flex flex-col sm:flex-row justify-between items-center text-center">
    <h1 class="text-2xl font-bold text-white mb-2 sm:mb-0">Data Berita</h1>
    <a href="dashboard.php" class="text-[#748DAE] bg-[#F5CBCB] px-3 py-1 rounded-lg hover:bg-[#FFEAEA] transition">Kembali</a>
  </header>

  <main class="flex-grow max-w-4xl mx-auto w-full p-4 sm:p-6">

    <!-- Pesan -->
    <?php if ($message): ?>
      <div id="alert" class="mb-4 p-3 rounded-lg text-center font-medium text-white <?= (strpos($message, 'berhasil') !== false) ? 'bg-green-500' : 'bg-red-500'; ?>">
        <?= $message; ?>
      </div>
    <?php endif; ?>

    <!-- Form -->
    <div class="bg-white p-4 sm:p-6 rounded-lg shadow-md mb-6">
      <h2 id="form-title" class="text-lg sm:text-xl font-bold mb-4 text-[#748DAE]">Tambah Data Berita</h2>
      <form method="POST" enctype="multipart/form-data" id="beritaForm" class="space-y-4">
        <input type="hidden" name="id_berita" id="id_berita">

        <div>
          <label class="block text-[#748DAE] font-semibold mb-1">Judul Berita</label>
          <input type="text" name="judul_berita" id="judul_berita" required placeholder="Judul berita..." class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#9ECAD6]">
        </div>

        <div>
          <label class="block text-[#748DAE] font-semibold mb-1">Isi Berita</label>
          <textarea name="isi_berita" id="isi_berita" rows="4" placeholder="Tulis isi berita..." class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#9ECAD6]"></textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-[#748DAE] font-semibold mb-1">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#9ECAD6]">
          </div>

          <div>
            <label class="block text-[#748DAE] font-semibold mb-1">Jenis Berita</label>
            <select name="jenis_berita" id="jenis_berita" required class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#9ECAD6]">
              <option value="">Pilih Jenis</option>
              <option value="Prestasi">Prestasi</option>
              <option value="Galeri">Galeri</option>
              <option value="Berita">Berita</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-[#748DAE] font-semibold mb-1">Foto Berita</label>
          <input type="file" name="foto_berita" id="foto_berita" accept="image/*" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-[#9ECAD6] bg-white">
          <img id="preview" src="" alt="Preview" class="mt-2 hidden w-32 h-32 object-cover rounded-lg border">
        </div>

        <div class="flex flex-col sm:flex-row justify-center gap-2 mt-4">
          <button type="submit" class="bg-[#9ECAD6] text-white px-4 py-2 rounded-lg hover:bg-[#748DAE] transition w-full sm:w-auto">Simpan</button>
          <button type="button" onclick="resetForm()" class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 transition w-full sm:w-auto">Reset</button>
        </div>
      </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white p-4 sm:p-6 rounded-lg shadow-md">
      <h2 class="text-lg sm:text-xl font-bold mb-4 text-[#748DAE]">Daftar Berita</h2>

      <div class="hidden sm:block overflow-x-auto">
        <table class="w-full border border-gray-200 text-center text-sm sm:text-base">
          <thead class="bg-[#9ECAD6] text-white">
            <tr>
              <th class="p-2">No</th>
              <th class="p-2">Judul</th>
              <th class="p-2">Tanggal</th>
              <th class="p-2">Jenis</th>
              <th class="p-2">Foto</th>
              <th class="p-2">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; while ($row = $berita_result->fetch_assoc()): ?>
              <tr class="border-t hover:bg-[#F9F9F9] transition">
                <td class="p-2"><?= $no++; ?></td>
                <td class="p-2"><?= htmlspecialchars($row['judul_berita']); ?></td>
                <td class="p-2"><?= $row['tanggal']; ?></td>
                <td class="p-2"><?= $row['jenis_berita']; ?></td>
                <td class="p-2">
                  <?php if ($row['foto_berita']): ?>
                    <img src="../uploads/<?= $row['foto_berita']; ?>" alt="Foto" class="w-16 h-16 object-cover rounded mx-auto">
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
                <td class="p-2 space-x-1">
                  <button onclick='editBerita(<?= json_encode($row) ?>)' class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500 text-sm">Edit</button>
                  <a href="?delete=<?= $row['id_berita'] ?>" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm" onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- Card view untuk mobile -->
      <div class="sm:hidden grid grid-cols-1 gap-4">
        <?php 
        $no = 1;
        $berita_result->data_seek(0);
        while ($row = $berita_result->fetch_assoc()): ?>
          <div class="border border-gray-200 rounded-lg p-3 shadow-sm bg-[#FAFAFA]">
            <div class="font-semibold text-[#748DAE] mb-1"><?= $no++ . ". " . htmlspecialchars($row['judul_berita']); ?></div>
            <div class="text-sm text-gray-600 mb-1">Tanggal: <?= $row['tanggal']; ?></div>
            <div class="text-sm text-gray-600 mb-2">Jenis: <?= $row['jenis_berita']; ?></div>
            <?php if ($row['foto_berita']): ?>
              <img src="../uploads/<?= $row['foto_berita']; ?>" class="w-full h-40 object-cover rounded mb-2">
            <?php endif; ?>
            <div class="flex gap-2">
              <button onclick='editBerita(<?= json_encode($row) ?>)' class="flex-1 bg-yellow-400 text-white py-1 rounded hover:bg-yellow-500 text-sm">Edit</button>
              <a href="?delete=<?= $row['id_berita'] ?>" class="flex-1 bg-red-500 text-white py-1 rounded hover:bg-red-600 text-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </main>

  <script>
    function editBerita(data) {
      document.getElementById('form-title').innerText = "Edit Data Berita";
      document.getElementById('id_berita').value = data.id_berita;
      document.getElementById('judul_berita').value = data.judul_berita;
      document.getElementById('isi_berita').value = data.isi_berita;
      document.getElementById('tanggal').value = data.tanggal;
      document.getElementById('jenis_berita').value = data.jenis_berita;
      if (data.foto_berita) {
        document.getElementById('preview').src = "../uploads/" + data.foto_berita;
        document.getElementById('preview').classList.remove("hidden");
      }
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetForm() {
      document.getElementById('form-title').innerText = "Tambah Data Berita";
      document.getElementById('beritaForm').reset();
      document.getElementById('id_berita').value = "";
      document.getElementById('preview').classList.add("hidden");
    }

    document.getElementById('foto_berita').addEventListener('change', function(e) {
      const file = e.target.files[0];
      const preview = document.getElementById('preview');
      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
      } else {
        preview.classList.add('hidden');
      }
    });

    setTimeout(() => {
      const alert = document.getElementById('alert');
      if (alert) alert.style.display = 'none';
    }, 3000);
  </script>
</body>
</html>
