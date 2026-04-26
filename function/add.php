<?php

include 'connect.php';

//mengambil data yang dikirimkan melalui form HTML
$nama_lengkap = $_POST['nama_lengkap'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tgl_lahir = $_POST['tgl_lahir'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$email = $_POST['email'];

// Query insert to tb
$query = "INSERT INTO tb_datasiswa (nama_lengkap, jenis_kelamin, tgl_lahir, alamat, no_hp, email) VALUES ('$nama_lengkap', '$jenis_kelamin', '$tgl_lahir', '$alamat', '$no_hp', '$email')";

$result = mysqli_query($koneksi, $query);
if (!$result) {
    die("Query Eror:" . mysqli_error($koneksi));
} else {
    echo "data berhasil dimasukkan ke database";
}
header("location: ../list_data.php");
?>