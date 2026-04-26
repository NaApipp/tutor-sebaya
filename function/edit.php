<?php
include "connect.php";

//mengambil data yang dikirimkan melalui form HTML
$id_siswa = $_GET['id_siswa'];
$nama_lengkap = $_POST["nama_lengkap"];
$alamat = $_POST["alamat"];
$jenis_kelamin = $_POST["jenis_kelamin"];
$tgl_lahir = $_POST["tgl_lahir"];
$no_hp = $_POST["no_hp"];
$email = $_POST["email"];

// Query SQL update data berdasarkan id_siswa
$sql = mysqli_query($koneksi, "UPDATE tb_datasiswa SET
nama_lengkap = '$nama_lengkap',
alamat = '$alamat',
jenis_kelamin = '$jenis_kelamin',
tgl_lahir = '$tgl_lahir',
no_hp = '$no_hp',
email = '$email'
WHERE id_siswa = '$id_siswa';
");

// if query 
if ($sql) {
    header("Location: ../list_data.php?msg=berhasil");
} else {
    header("Location: ../ubah.php?id_siswa=$id_siswa&msg=gagal");
}
?>