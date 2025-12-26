<?php
include '../config/db.php';

$id = $_POST['id_guru'];

$nama = $_POST['nama_guru'];
$nik = $_POST['nik'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$kelas = $_POST['kelas'];
$jabatan = $_POST['jabatan'];
$status_guru = $_POST['status_guru'];
$pendidikan = $_POST['pendidikan_terakhir'];
$tahun = $_POST['tahun_mengajar'];
$sertifikasi = $_POST['sertifikasi'];
$no_hp = $_POST['no_hp'];
$email = $_POST['email'];
$alamat = $_POST['alamat'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$tempat_lahir = $_POST['tempat_lahir'];
$agama = $_POST['agama'];

// cek apakah upload foto baru atau tidak
if (!empty($_FILES['foto_guru']['name'])) {
    $targetDir = "../uploads/";
    $foto = basename($_FILES['foto_guru']['name']);
    $targetFile = $targetDir . $foto;
    move_uploaded_file($_FILES['foto_guru']['tmp_name'], $targetFile);

    $sql = "UPDATE guru SET 
        nama_guru=?, nik=?, jenis_kelamin=?, kelas=?, jabatan=?, status_guru=?,
        pendidikan_terakhir=?, foto_guru=?, tahun_mengajar=?, sertifikasi=?,
        no_hp=?, email=?, alamat=?, tanggal_lahir=?, tempat_lahir=?, agama=?
        WHERE id_guru=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssisssssssi",
        $nama, $nik, $jenis_kelamin, $kelas, $jabatan, $status_guru,
        $pendidikan, $foto, $tahun, $sertifikasi,
        $no_hp, $email, $alamat, $tanggal_lahir, $tempat_lahir, $agama,
        $id
    );

} else {

    $sql = "UPDATE guru SET 
        nama_guru=?, nik=?, jenis_kelamin=?, kelas=?, jabatan=?, status_guru=?,
        pendidikan_terakhir=?, tahun_mengajar=?, sertifikasi=?,
        no_hp=?, email=?, alamat=?, tanggal_lahir=?, tempat_lahir=?, agama=?
        WHERE id_guru=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssisisssss i",
        $nama, $nik, $jenis_kelamin, $kelas, $jabatan, $status_guru,
        $pendidikan, $tahun, $sertifikasi,
        $no_hp, $email, $alamat, $tanggal_lahir, $tempat_lahir, $agama,
        $id
    );
}

$stmt->execute();
?>