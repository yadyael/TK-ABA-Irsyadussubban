<?php
include '../config/db.php';

$filter = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$kelasQuery = "";

if ($filter == "TK A") {
    $kelasQuery = "WHERE kelas='TK A'";
} elseif ($filter == "TK B") {
    $kelasQuery = "WHERE kelas='TK B'";
}

$sql = "SELECT * FROM guru $kelasQuery ORDER BY id_guru DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Print Data Guru</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="p-6">

<h1 class="text-2xl font-bold mb-4">Laporan Data Guru</h1>

<table class="w-full border border-black border-collapse text-sm">
    <thead>
        <tr class="bg-gray-300">
            <th class="border p-2">ID</th>
            <th class="border p-2">Nama Guru</th>
            <th class="border p-2">NIK</th>
            <th class="border p-2">Jenis Kelamin</th>
            <th class="border p-2">Kelas</th>
            <th class="border p-2">Jabatan</th>
            <th class="border p-2">Status</th>
            <th class="border p-2">Pendidikan</th>
            <th class="border p-2">Tahun Mengajar</th>
            <th class="border p-2">Sertifikasi</th>
            <th class="border p-2">No HP</th>
            <th class="border p-2">Email</th>
            <th class="border p-2">Alamat</th>
            <th class="border p-2">Tanggal Lahir</th>
            <th class="border p-2">Tempat Lahir</th>
            <th class="border p-2">Agama</th>
            <th class="border p-2">Foto</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        while ($row = $result->fetch_assoc()) {
            echo "
            <tr class='odd:bg-gray-100'>
                <td class='border p-2'>{$row['id_guru']}</td>
                <td class='border p-2'>{$row['nama_guru']}</td>
                <td class='border p-2'>{$row['nik']}</td>
                <td class='border p-2'>{$row['jenis_kelamin']}</td>
                <td class='border p-2'>{$row['kelas']}</td>
                <td class='border p-2'>{$row['jabatan']}</td>
                <td class='border p-2'>{$row['status_guru']}</td>
                a<td class='border p-2'>{$row['pendidikan_terakhir']}</td>
                <td class='border p-2'>{$row['tahun_mengajar']}</td>
                <td class='border p-2'>{$row['sertifikasi']}</td>
                <td class='border p-2'>{$row['no_hp']}</td>
                <td class='border p-2'>{$row['email']}</td>
                <td class='border p-2'>{$row['alamat']}</td>
                <td class='border p-2'>{$row['tanggal_lahir']}</td>
                <td class='border p-2'>{$row['tempat_lahir']}</td>
                <td class='border p-2'>{$row['agama']}</td>
                <td class='border p-2'>
                    <img src='../uploads/{$row['foto_guru']}' class='w-12 h-12 object-cover'>
                </td>
            </tr>
            ";
        }
        ?>
    </tbody>
</table>

<script>
window.print();
</script>

</body>
</html>
