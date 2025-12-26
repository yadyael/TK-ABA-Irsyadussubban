<?php
include '../config/db.php';

$result = $conn->query("
  SELECT *
  FROM guru
  ORDER BY kelas, jabatan, nama_guru
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Data Guru</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
@media print {
  body * {
    visibility: hidden;
  }

  #printArea, #printArea * {
    visibility: visible;
  }

  #printArea {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
  }

  table {
    font-size: 10px;
  }

  th, td {
    border: 1px solid black !important;
    padding: 4px !important;
  }
}
</style>
</head>

<body class="bg-[#F8FAFB]">

<!-- HEADER WEB (TIDAK IKUT PRINT) -->
<header class="bg-[#9ECAD6] p-4 flex justify-between items-center">
  <h1 class="text-2xl font-bold text-white">Laporan Data Guru</h1>
  <div class="flex gap-2">
    <a href="dashboard.php" class="bg-[#F5CBCB] px-3 py-1 rounded text-[#748DAE]">Kembali</a>
    <button onclick="window.print()" class="bg-white px-3 py-1 rounded text-[#748DAE] font-semibold">
      Print
    </button>
  </div>
</header>

<!-- PRINT AREA -->
<div id="printArea" class="p-6">

  <h2 class="text-center text-xl font-bold mb-1">
    LAPORAN DATA GURU
  </h2>
  <p class="text-center mb-4 text-sm">
    TK ABA III Irsyadussyubban
  </p>

<?php
$currentKelas = null;
$no = 1;

while ($row = $result->fetch_assoc()) {

  if ($currentKelas !== $row['kelas']) {
    if ($currentKelas !== null) {
      echo "</tbody></table><br>";
    }

    $currentKelas = $row['kelas'];
    $no = 1;

    echo "
    <h3 class='font-bold text-lg mt-6 mb-2'>
      Pengajar {$currentKelas}
    </h3>

    <table class='w-full border-collapse text-sm'>
      <thead>
        <tr class='bg-gray-200'>
          <th>No</th>
          <th>Nama Guru</th>
          <th>Jenis Kelamin</th>
          <th>Jabatan</th>
          <th>Status</th>
          <th>Pendidikan</th>
          <th>Sertifikasi</th>
          <th>TTL</th>
          <th>NIK</th>
          <th>No HP</th>
          <th>Email</th>
          <th>Alamat</th>
        </tr>
      </thead>
      <tbody>
    ";
  }

  echo "
  <tr>
    <td>{$no}</td>
    <td>{$row['nama_guru']}</td>
    <td>{$row['jenis_kelamin']}</td>
    <td>{$row['jabatan']}</td>
    <td>{$row['status_guru']}</td>
    <td>{$row['pendidikan_terakhir']}</td>
    <td>{$row['sertifikasi']}</td>
    <td>{$row['tempat_lahir']}, {$row['tanggal_lahir']}</td>
    <td>{$row['nik']}</td>
    <td>{$row['no_hp']}</td>
    <td>{$row['email']}</td>
    <td>{$row['alamat']}</td>
  </tr>
  ";

  $no++;
}

if ($currentKelas !== null) {
  echo "</tbody></table>";
}
?>

</div>

</body>
</html>
