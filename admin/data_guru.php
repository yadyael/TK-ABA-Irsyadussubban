<?php
include '../config/db.php';
session_start();

// Handle insert
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $nama_guru = $_POST['nama_guru'];
    $tahun_mengajar = $_POST['tahun_mengajar'];
    $kelas = $_POST['kelas'];

    $foto = '';
    if (!empty($_FILES['foto_guru']['name'])) {
        $targetDir = "../uploads/";
        $foto = basename($_FILES['foto_guru']['name']);
        $targetFile = $targetDir . $foto;
        move_uploaded_file($_FILES['foto_guru']['tmp_name'], $targetFile);
    }

    $sql = "INSERT INTO guru (
    nama_guru, nik, jenis_kelamin, kelas, jabatan, status_guru,
    pendidikan_terakhir, foto_guru, tahun_mengajar, sertifikasi,
    no_hp, email, alamat, tanggal_lahir, tempat_lahir, agama
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssissssssss",
        $nama_guru, $nik, $jenis_kelamin, $kelas, $jabatan, $status_guru,
        $pendidikan, $foto, $tahun_mengajar, $sertifikasi,
        $no_hp, $email, $alamat, $tanggal_lahir, $tempat_lahir, $agama
    );

    $stmt->execute();

    header("Location: data_guru.php");
    exit();
}

// Get all data guru
$result = $conn->query("SELECT * FROM guru ORDER BY id_guru DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Guru</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFB] text-[#333] min-h-screen">

  <!-- Header -->
  <header class="bg-[#9ECAD6] shadow-md p-4 flex flex-col sm:flex-row justify-between items-center gap-2 sm:gap-0">
    <h1 class="text-2xl font-bold text-white text-center sm:text-left">Data Guru</h1>
    <div class="mt-2 sm:mt-0">
      <a href="dashboard.php" class="text-[#748DAE] bg-[#F5CBCB] px-3 py-1 rounded-lg hover:bg-[#FFEAEA] transition">Kembali</a>
    </div>
  </header>

  <div class="p-4 max-w-5xl mx-auto">

    <!-- Form -->
    <form method="POST" enctype="multipart/form-data" autocomplete="off" class="bg-white p-4 rounded-lg shadow mb-6 space-y-3">
      <h2 class="text-lg font-semibold mb-2 text-[#748DAE]">Tambah Data Guru</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block mb-1 font-medium text-sm">NIK</label>
          <input type="text" name="nik" class="w-full border rounded-lg px-3 py-2">
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">Jenis Kelamin</label>
          <select name="jenis_kelamin" class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Pilih --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
          </select>
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">Jabatan</label>
          <select name="jabatan" class="w-full border rounded-lg px-3 py-2">
            <option value="Guru Kelas">Guru Kelas</option>
            <option value="Guru Pendamping">Guru Pendamping</option>
            <option value="Kepala TK">Kepala TK</option>
          </select>
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">Status Guru</label>
          <select name="status_guru" class="w-full border rounded-lg px-3 py-2">
            <option value="Tetap">Tetap</option>
            <option value="Honorer">Honorer</option>
            <option value="Kontrak">Kontrak</option>
          </select>
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">Pendidikan Terakhir</label>
          <input type="text" name="pendidikan_terakhir" class="w-full border rounded-lg px-3 py-2">
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">Sertifikasi</label>
          <select name="sertifikasi" class="w-full border rounded-lg px-3 py-2">
            <option value="Tidak">Tidak</option>
            <option value="Ya">Ya</option>
          </select>
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">No HP</label>
          <input type="text" name="no_hp" class="w-full border rounded-lg px-3 py-2">
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">Email</label>
          <input type="email" name="email" class="w-full border rounded-lg px-3 py-2">
        </div>

        <div class="sm:col-span-2">
          <label class="block mb-1 font-medium text-sm">Alamat</label>
          <textarea name="alamat" class="w-full border rounded-lg px-3 py-2"></textarea>
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">Tanggal Lahir</label>
          <input type="date" name="tanggal_lahir" class="w-full border rounded-lg px-3 py-2">
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">Tempat Lahir</label>
          <input type="text" name="tempat_lahir" class="w-full border rounded-lg px-3 py-2">
        </div>

        <div>
          <label class="block mb-1 font-medium text-sm">Agama</label>
          <input type="text" name="agama" class="w-full border rounded-lg px-3 py-2">
        </div>

      </div>

      <button type="submit" name="add" class="bg-[#9ECAD6] text-white px-4 py-2 rounded-lg hover:bg-[#8BB6C1] transition w-full sm:w-auto">
        Simpan
      </button>
    </form>

    <!-- Tabel Data -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
      <table class="w-full border-collapse">
        <thead class="bg-[#9ECAD6] text-white">
          <tr>
            <th class="py-2 px-3">No</th>
            <th class="py-2 px-3">Nama</th>
            <th class="py-2 px-3">NIK</th>
            <th class="py-2 px-3">Gender</th>
            <th class="py-2 px-3">Kelas</th>
            <th class="py-2 px-3">Jabatan</th>
            <th class="py-2 px-3">Status</th>
            <th class="py-2 px-3">Pendidikan</th>
            <th class="py-2 px-3">Tahun</th>
            <th class="py-2 px-3">Sertifikasi</th>
            <th class="py-2 px-3">Kontak</th>
            <th class="py-2 px-3">TTL</th>
            <th class="py-2 px-3">Agama</th>
            <th class="py-2 px-3">Foto</th>
            <th class="py-2 px-3">Aksi</th>
          </tr>
        </thead>

        <tbody id="guruTable">
          <?php 
          $no = 1;
          while ($row = $result->fetch_assoc()): ?>
            <tr class="border-b hover:bg-gray-50">
              <td class="py-2 px-3"><?= $no++ ?></td>
              <td class="py-2 px-3"><?= $row['nama_guru'] ?></td>
              <td class="py-2 px-3"><?= $row['nik'] ?></td>
              <td class="py-2 px-3"><?= $row['jenis_kelamin'] ?></td>
              <td class="py-2 px-3"><?= $row['kelas'] ?></td>
              <td class="py-2 px-3"><?= $row['jabatan'] ?></td>
              <td class="py-2 px-3"><?= $row['status_guru'] ?></td>
              <td class="py-2 px-3"><?= $row['pendidikan_terakhir'] ?></td>
              <td class="py-2 px-3"><?= $row['tahun_mengajar'] ?></td>
              <td class="py-2 px-3"><?= $row['sertifikasi'] ?></td>
              <td class="py-2 px-3">
                <b>HP:</b> <?= $row['no_hp'] ?><br>
                <b>Email:</b> <?= $row['email'] ?>
              </td>
              <td class="py-2 px-3">
                <?= $row['tempat_lahir'] ?>,
                <?= $row['tanggal_lahir'] ?>
              </td>
              <td class="py-2 px-3"><?= $row['agama'] ?></td>

              <td class="py-2 px-3">
                <?php if ($row['foto_guru']): ?>
                  <img src="../uploads/<?= $row['foto_guru'] ?>" class="w-12 h-12 object-cover rounded-full mx-auto">
                <?php else: ?>
                  <span class="text-gray-400 italic">Belum ada</span>
                <?php endif; ?>
              </td>

              <td class="py-2 px-3">
                <div class="flex flex-wrap sm:flex-nowrap gap-2 justify-center">
                  <button 
                    onclick='editGuru(<?= json_encode($row) ?>)' 
                    class="bg-yellow-400 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-yellow-500 w-full sm:w-auto transition">
                    Edit
                  </button>
                  <button 
                    onclick="confirmDelete(<?= $row['id_guru'] ?>)" 
                    class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-600 w-full sm:w-auto transition">
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

  <!-- Modal Edit -->
  <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg max-w-lg w-full relative">
      <h3 class="text-lg font-bold text-[#748DAE] mb-4">Edit Data Guru</h3>

      <form id="editForm" enctype="multipart/form-data">
        <input type="hidden" name="id_guru" id="edit_id">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

          <div>
            <label>Nama</label>
            <input type="text" name="nama_guru" id="edit_nama" class="w-full border p-2 rounded">
          </div>

          <div>
            <label>NIK</label>
            <input type="text" name="nik" id="edit_nik" class="w-full border p-2 rounded">
          </div>

          <div>
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" id="edit_gender" class="w-full border p-2 rounded">
              <option value="Perempuan">Perempuan</option>
              <option value="Laki-laki">Laki-laki</option>
            </select>
          </div>

          <div>
            <label>Kelas</label>
            <select name="kelas" id="edit_kelas" class="w-full border p-2 rounded">
              <option value="TK A">TK A</option>
              <option value="TK B">TK B</option>
            </select>
          </div>

          <div>
            <label>Jabatan</label>
            <select name="jabatan" id="edit_jabatan" class="w-full border p-2 rounded">
              <option value="Guru Kelas">Guru Kelas</option>
              <option value="Guru Pendamping">Guru Pendamping</option>
              <option value="Kepala TK">Kepala TK</option>
            </select>
          </div>

          <div>
            <label>Status</label>
            <select name="status_guru" id="edit_status" class="w-full border p-2 rounded">
              <option value="Tetap">Tetap</option>
              <option value="Honorer">Honorer</option>
              <option value="Kontrak">Kontrak</option>
            </select>
          </div>

          <div>
            <label>Pendidikan</label>
            <input type="text" name="pendidikan_terakhir" id="edit_pendidikan" class="w-full border p-2 rounded">
          </div>

          <div>
            <label>Tahun Mengajar</label>
            <input type="number" name="tahun_mengajar" id="edit_tahun" class="w-full border p-2 rounded">
          </div>

          <div>
            <label>Sertifikasi</label>
            <select name="sertifikasi" id="edit_sertif" class="w-full border p-2 rounded">
              <option value="Ya">Ya</option>
              <option value="Tidak">Tidak</option>
            </select>
          </div>

          <div>
            <label>No HP</label>
            <input type="text" name="no_hp" id="edit_hp" class="w-full border p-2 rounded">
          </div>

          <div>
            <label>Email</label>
            <input type="email" name="email" id="edit_email" class="w-full border p-2 rounded">
          </div>

          <div class="sm:col-span-2">
            <label>Alamat</label>
            <textarea name="alamat" id="edit_alamat" class="w-full border p-2 rounded"></textarea>
          </div>

          <div>
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="edit_tanggal" class="w-full border p-2 rounded">
          </div>

          <div>
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" id="edit_tempat" class="w-full border p-2 rounded">
          </div>

          <div class="sm:col-span-2">
            <label>Agama</label>
            <input type="text" name="agama" id="edit_agama" class="w-full border p-2 rounded">
          </div>

          <div class="sm:col-span-2">
            <label>Foto Guru</label>
            <input type="file" name="foto_guru" accept="image/*" class="w-full border p-2 rounded">
          </div>

        </div>

        <div class="mt-4 flex justify-end gap-2">
          <button type="button" onclick="closeModal()" class="px-3 py-1 rounded bg-gray-300">Batal</button>
          <button type="submit" class="px-3 py-1 rounded bg-[#9ECAD6] text-white">Simpan</button>
        </div>
      </form>

    </div>
  </div>


  <!-- Modal Delete -->
  <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg text-center">
      <p class="mb-4 text-gray-700">Yakin ingin menghapus data ini?</p>
      <div class="flex justify-center gap-3">
        <button onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
        <button id="deleteConfirmBtn" class="px-4 py-2 bg-red-500 text-white rounded">Hapus</button>
      </div>
    </div>
  </div>

  <script>
    const editModal = document.getElementById("editModal");
    const deleteModal = document.getElementById("deleteModal");

    function editGuru(data) {
    document.getElementById('edit_id').value = data.id_guru;
    document.getElementById('edit_nama').value = data.nama_guru;
    document.getElementById('edit_nik').value = data.nik;
    document.getElementById('edit_gender').value = data.jenis_kelamin;
    document.getElementById('edit_kelas').value = data.kelas;
    document.getElementById('edit_jabatan').value = data.jabatan;
    document.getElementById('edit_status').value = data.status_guru;
    document.getElementById('edit_pendidikan').value = data.pendidikan_terakhir;
    document.getElementById('edit_tahun').value = data.tahun_mengajar;
    document.getElementById('edit_sertif').value = data.sertifikasi;
    document.getElementById('edit_hp').value = data.no_hp;
    document.getElementById('edit_email').value = data.email;
    document.getElementById('edit_alamat').value = data.alamat;
    document.getElementById('edit_tanggal').value = data.tanggal_lahir;
    document.getElementById('edit_tempat').value = data.tempat_lahir;
    document.getElementById('edit_agama').value = data.agama;

    editModal.classList.remove("hidden");
  }


    function closeModal() {
      editModal.classList.add("hidden");
      deleteModal.classList.add("hidden");
    }

    function confirmDelete(id) {
      deleteModal.classList.remove("hidden");
      document.getElementById("deleteConfirmBtn").onclick = () => {
        fetch(`guru_delete.php?id=${id}`, { method: "GET", cache: "no-store" })
          .then(() => location.reload());
      };
    }

    // Edit form AJAX
    document.getElementById("editForm").onsubmit = async (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);
      await fetch("guru_edit.php", { method: "POST", body: formData });
      closeModal();
      location.reload();
    };
  </script>
</body>
</html>
