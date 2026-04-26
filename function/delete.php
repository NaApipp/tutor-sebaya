 <?php
include "connect.php";

//mengambil data yang dikirimkan melalui table HTML
$id_siswa = $_GET['id_siswa'];

// query for delete data berdasarkan id_siswa
$sql = mysqli_query($koneksi, "DELETE FROM tb_datasiswa WHERE id_siswa = '$id_siswa'");

if ($sql) {
    header("Location: ../list_data.php?msg=berhasil");
} else {
    header("Location: ../list_data.php?msg=gagal");
}
?>