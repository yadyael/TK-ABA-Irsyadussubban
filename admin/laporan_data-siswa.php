<?php
include '../config/db.php';

$result = $conn->query("
  SELECT 
    s.*, 
    k.nama_kelas
  FROM siswa s
  LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
  ORDER BY k.nama_kelas, s.nama_lengkap
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Data Siswa</title>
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
  <h1 class="text-2xl font-bold text-white">Laporan Data Siswa</h1>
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
    LAPORAN DATA SISWA
  </h2>
  <p class="text-center mb-4 text-sm">
    TK ABA III Irsyadussyubban
  </p>

<?php
$currentKelas = null;
$no = 1;

while ($row = $result->fetch_assoc()) {

  if ($currentKelas !== $row['nama_kelas']) {
    if ($currentKelas !== null) {
      echo "</tbody></table><br>";
    }

    $currentKelas = $row['nama_kelas'];
    $no = 1;

    echo "
    <h3 class='font-bold text-lg mt-6 mb-2'>
      Kelas {$currentKelas}
    </h3>

    <table class='w-full border-collapse text-sm'>
      <thead>
        <tr class='bg-gray-200'>
          <th>No</th>
          <th>Nama Lengkap</th>
          <th>Nama Panggilan</th>
          <th>Gender</th>
          <th>Tempat, Tanggal Lahir</th>
          <th>NIK</th>
          <th>Nama Ibu</th>
          <th>No HP Ibu</th>
          <th>Alamat</th>
        </tr>
      </thead>
      <tbody>
    ";
  }

  echo "
  <tr>
    <td>{$no}</td>
    <td>{$row['nama_lengkap']}</td>
    <td>{$row['nama_panggilan']}</td>
    <td>{$row['gender']}</td>
    <td>{$row['tempat_lahir']}, {$row['tanggal_lahir']}</td>
    <td>{$row['nik']}</td>
    <td>{$row['nama_ibu']}</td>
    <td>{$row['no_hp_ibu']}</td>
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
