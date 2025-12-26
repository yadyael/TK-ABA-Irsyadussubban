<?php
include '../config/db.php';
session_start();

$message = '';

/* =========================
        HANDLE DELETE
========================= */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM siswa WHERE id_siswa=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['message'] = "Data siswa berhasil dihapus!";
    header("Location: siswa.php");
    exit;
}

/* =========================
    HANDLE INSERT / UPDATE
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_siswa       = $_POST['id_siswa'] ?? null;
    $nama_lengkap   = $_POST['nama_lengkap'] ?? '';
    $nama_panggilan = $_POST['nama_panggilan'] ?? '';
    $gender         = $_POST['gender'] ?? '';
    $tempat_lahir   = $_POST['tempat_lahir'] ?? '';
    $tanggal_lahir  = $_POST['tanggal_lahir'] ?? '';
    $alamat         = $_POST['alamat'] ?? '';
    $nik            = $_POST['nik'] ?? '';
    $nama_ibu       = $_POST['nama_ibu'] ?? '';
    $no_hp_ibu      = $_POST['no_hp_ibu'] ?? '';
    $id_kelas       = $_POST['id_kelas'] ?? '';

    if ($id_siswa) {
        $query = "UPDATE siswa 
                    SET nama_lengkap=?, nama_panggilan=?, gender=?, tempat_lahir=?, 
                        tanggal_lahir=?, alamat=?, nik=?, nama_ibu=?, no_hp_ibu=?, id_kelas=? 
                  WHERE id_siswa=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssssssiii", $nama_lengkap, $nama_panggilan, $gender, 
            $tempat_lahir, $tanggal_lahir, $alamat, $nik, $nama_ibu, $no_hp_ibu, $id_kelas, $id_siswa);

        $message = $stmt->execute() ? "Data siswa berhasil diperbarui!" : "Gagal memperbarui data siswa.";
    } else {
        $query = "INSERT INTO siswa 
                    (nama_lengkap, nama_panggilan, gender, tempat_lahir, tanggal_lahir, alamat, nik, nama_ibu, no_hp_ibu, id_kelas) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssssssi",
          $nama_lengkap,
          $nama_panggilan,
          $gender,
          $tempat_lahir,
          $tanggal_lahir,
          $alamat,
          $nik,
          $nama_ibu,
          $no_hp_ibu,
          $id_kelas
        );

        $message = $stmt->execute() ? "Data siswa berhasil ditambahkan!" : "Gagal menambahkan data siswa.";
    }
}

/* =========================
          GET DATA
========================= */
$siswa_result = $conn->query("
    SELECT s.*, k.nama_kelas 
    FROM siswa s
    LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
    ORDER BY s.id_siswa DESC
");

$kelas_result = $conn->query("SELECT * FROM kelas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Siswa - Admin TK ABA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .input-style {
            @apply w-full px-3 py-2 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-[#9ECAD6] focus:bg-white outline-none transition;
        }
        .action-edit {
            @apply bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm;
        }
        .action-delete {
            @apply bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm;
        }
    </style>
</head>
<body class="bg-[#FFEAEA] min-h-screen flex flex-col">

<!-- HEADER -->
<header class="bg-[#9ECAD6] shadow-md p-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-white">Data Siswa</h1>
    <a href="dashboard.php" 
       class="text-[#748DAE] bg-[#F5CBCB] px-4 py-1 rounded-lg hover:bg-[#FFEAEA] transition">
       Kembali
    </a>
</header>

<main class="flex-grow max-w-5xl mx-auto w-full p-4 sm:p-6">

<!-- Alert -->
<?php if ($message): ?>
    <div id="alert" 
         class="mb-4 p-3 rounded-lg text-center text-white font-medium 
         <?= (str_contains($message, 'berhasil')) ? 'bg-green-500' : 'bg-red-500' ?>">
         <?= $message; ?>
    </div>
<?php endif; ?>

<!-- FORM -->
<div class="bg-white shadow-md rounded-xl p-6 border border-gray-200 mb-8">
  <h2 id="form-title" class="text-xl font-bold text-[#748DAE] mb-6">
    Tambah Data Siswa
  </h2>

  <form id="siswaForm" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">

    <input type="hidden" name="id_siswa" id="id_siswa">

    <!-- Nama Lengkap -->
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-gray-600">Nama Lengkap</label>
      <input type="text" name="nama_lengkap" id="nama_lengkap" required class="input-style border border-blue-700">
    </div>

    <!-- Nama Panggilan -->
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-gray-600">Nama Panggilan</label>
      <input type="text" name="nama_panggilan" id="nama_panggilan" required class="input-style border border-blue-700">
    </div>

    <!-- Gender -->
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-gray-600">Jenis Kelamin</label>
      <select name="gender" id="gender" required class="input-style border border-blue-700">
        <option value="">Pilih</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
      </select>
    </div>

    <!-- Tempat Lahir -->
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-gray-600">Tempat Lahir</label>
      <input type="text" name="tempat_lahir" id="tempat_lahir" class="input-style border border-blue-700">
    </div>

    <!-- Tanggal Lahir -->
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-gray-600">Tanggal Lahir</label>
      <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="input-style border border-blue-700">
    </div>

    <!-- NIK -->
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-gray-600">NIK</label>
      <input type="text" name="nik" id="nik" class="input-style border border-blue-700">
    </div>

    <!-- Nama Ibu -->
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-gray-600">Nama Ibu</label>
      <input type="text" name="nama_ibu" id="nama_ibu" class="input-style border border-blue-700">
    </div>

    <!-- No HP -->
    <div class="flex flex-col gap-1">
      <label class="text-sm font-medium text-gray-600">No HP Ibu</label>
      <input type="text" name="no_hp_ibu" id="no_hp_ibu" class="input-style border border-blue-700">
    </div>

    <!-- Alamat -->
    <div class="flex flex-col gap-1 md:col-span-2">
      <label class="text-sm font-medium text-gray-600">Alamat</label>
      <textarea name="alamat" id="alamat" rows="2" class="input-style border border-blue-700"></textarea>
    </div>

    <!-- Kelas -->
    <div class="flex flex-col gap-1 md:col-span-2">
      <label class="text-sm font-medium text-gray-600">Kelas</label>
      <select name="id_kelas" id="id_kelas" required class="input-style border border-blue-700">
        <option value="">Pilih kelas</option>
        <?php while ($k = $kelas_result->fetch_assoc()): ?>
          <option value="<?= $k['id_kelas'] ?>"><?= $k['nama_kelas'] ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <!-- Buttons -->
    <div class="flex gap-3 justify-end md:col-span-2 mt-2">
      <button type="button" onclick="resetForm()" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
        Reset
      </button>
      <button type="submit" class="px-5 py-2 bg-[#9ECAD6] text-white font-semibold rounded-lg hover:bg-[#7FB7C6]">
        Simpan
      </button>
    </div>

  </form>
</div>

<!-- TABLE -->
<div class="bg-white shadow-md rounded-xl p-5 border border-gray-100 overflow-auto">
    <h2 class="text-xl font-bold text-[#748DAE] mb-4">Daftar Siswa</h2>

    <table class="w-full border text-sm">
        <thead class="bg-[#9ECAD6] text-white">
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Panggilan</th>
            <th>Gender</th>
            <th>Lahir</th>
            <th>NIK</th>
            <th>Ibu</th>
            <th>No HP</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>
        </thead>

        <tbody>
        <?php $no = 1; while ($row = $siswa_result->fetch_assoc()): ?>
            <tr class="border-t">
                <td><?= $no++ ?></td>
                <td><?= $row['nama_lengkap'] ?></td>
                <td><?= $row['nama_panggilan'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= $row['tempat_lahir'] ?>, <?= $row['tanggal_lahir'] ?></td>
                <td><?= $row['nik'] ?></td>
                <td><?= $row['nama_ibu'] ?></td>
                <td><?= $row['no_hp_ibu'] ?></td>
                <td><?= $row['nama_kelas'] ?></td>
                  <td class="flex justify-center items-center gap-2 py-1">
                    <button class="action-edit 
               bg-yellow-100 text-yellow-700 
               hover:bg-yellow-500 hover:text-white
               px-2 py-0.5 text-sm rounded-md transition" 
                            data-id="<?= $row['id_siswa'] ?>"
                            data-nama_lengkap="<?= htmlspecialchars($row['nama_lengkap']) ?>"
                            data-nama_panggilan="<?= htmlspecialchars($row['nama_panggilan']) ?>"
                            data-gender="<?= $row['gender'] ?>"
                            data-tempat_lahir="<?= htmlspecialchars($row['tempat_lahir']) ?>"
                            data-tanggal_lahir="<?= $row['tanggal_lahir'] ?>"
                            data-alamat="<?= htmlspecialchars($row['alamat']) ?>"
                            data-nik="<?= $row['nik'] ?>"
                            data-nama_ibu="<?= htmlspecialchars($row['nama_ibu']) ?>"
                            data-no_hp_ibu="<?= $row['no_hp_ibu'] ?>"
                            data-id_kelas="<?= $row['id_kelas'] ?>">
                        Edit
                    </button>
                    <!-- <button class="action-delete 
               bg-red-100 text-red-700
               hover:bg-red-500 hover:text-white
               px-2 py-0.5 text-sm rounded-md transition" data-id="<?= $row['id_siswa'] ?>">Hapus</button>
                </td> -->

                <button
                    type="button"
                    class="action-delete 
                          bg-red-100 text-red-700
                          hover:bg-red-500 hover:text-white
                          px-2 py-0.5 text-sm rounded-md transition"
                    onclick="confirmDelete(<?= $row['id_siswa'] ?>)">
                    Hapus
                  </button>
                <!-- <button class="action-delete 
               bg-red-100 text-red-700
               hover:bg-red-500 hover:text-white
               px-2 py-0.5 text-sm rounded-md transition"
                onclick="confirmDelete(<?= $row['id_siswa'] ?>)">
                Hapus
              </button> -->
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- DELETE MODAL -->
<div id="deleteModal" 
     class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg text-center shadow-lg w-80">
        <p class="mb-4 text-gray-700">Yakin ingin menghapus data siswa ini?</p>
        <div class="flex justify-center gap-3">
            <button onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</button>
            <button id="deleteConfirmBtn" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Hapus</button>
        </div>
    </div>
</div>

<script>
const deleteModal = document.getElementById("deleteModal");
const deleteConfirmBtn = document.getElementById("deleteConfirmBtn");
let currentDeleteId = null;

function confirmDelete(id) {
    currentDeleteId = id;
    deleteModal.classList.remove("hidden");
}

function closeModal() {
    deleteModal.classList.add("hidden");
    currentDeleteId = null;
}

deleteConfirmBtn.onclick = async () => {
    if (!currentDeleteId) return;
    await fetch(`?delete=${currentDeleteId}`, { method: "GET", cache: "no-store" });
    closeModal();
    location.reload();
};

function editSiswa(data) {
    document.getElementById('form-title').innerText = "Edit Data Siswa";
    for (const key in data) {
        if (document.getElementById(key)) {
            document.getElementById(key).value = data[key];
        }
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('form-title').innerText = "Tambah Data Siswa";
    document.getElementById('siswaForm').reset();
    document.getElementById('id_siswa').value = "";
}

setTimeout(() => {
    const alert = document.getElementById('alert');
    if (alert) alert.style.display = 'none';
}, 3000);
</script>

<script>
document.querySelectorAll('.action-edit').forEach(btn => {
    btn.addEventListener('click', () => {

        document.getElementById('form-title').innerText = "Edit Data Siswa";

        document.getElementById('id_siswa').value = btn.dataset.id;
        document.getElementById('nama_lengkap').value = btn.dataset.nama_lengkap;
        document.getElementById('nama_panggilan').value = btn.dataset.nama_panggilan;
        document.getElementById('gender').value = btn.dataset.gender;
        document.getElementById('tempat_lahir').value = btn.dataset.tempat_lahir;
        document.getElementById('tanggal_lahir').value = btn.dataset.tanggal_lahir;
        document.getElementById('alamat').value = btn.dataset.alamat;
        document.getElementById('nik').value = btn.dataset.nik;
        document.getElementById('nama_ibu').value = btn.dataset.nama_ibu;
        document.getElementById('no_hp_ibu').value = btn.dataset.no_hp_ibu;
        document.getElementById('id_kelas').value = btn.dataset.id_kelas;

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});
</script>

</body>
</html>
