<?php
include "function/connect.php";

$id_siswa = $_GET['id_siswa'];

$get_data = mysqli_query($koneksi, "SELECT * FROM tb_datasiswa WHERE id_siswa='$id_siswa'");
$row_data = mysqli_fetch_array($get_data);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 4 Kendal | Update Data</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body>


      <!-- Section Form -->
    <section class="py-20 px-20" id="form">
        <div class="flex flex-col justify-center items-center">
            <!-- Headline Text -->
            <div class="mb-5">
                <h1 class="text-center font-2xl font-bold mb-2">Formulir Data Sekolah</h1>
                <p>Silahkan lengkapi formulir di bawah ini dengan data yang valid</p>
            </div>
            <form action="function/edit.php?id_siswa=<?= $id_siswa ?>" method="post" class="container p-5 rounded-2xl border flex flex-col gap-3">
                
            <!-- Nama Lengkap -->
                <div class="mb-3 flex flex-col gap-3">
                    <label for="nama_lengkap">Nama Lengkap: </label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" placeholder="Masukkan Nama Lengkap..."
                        class="p-3 border rounded-xl bg-gray-100 placeholder:text-gray-400"
                        value="<?= $row_data['nama_lengkap']?>">
                </div>

                <!-- Jenis Kelamin -->
                <div class="flex flex-col gap-3">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <div class="flex flex-row gap-3">
                        <input type="radio" name="jenis_kelamin" id="laki_laki" value="laki_laki" <?= ($row_data['jenis_kelamin'] == 'laki_laki') ? 'checked' : '' ?>>
                        <label for="laki_laki">Laki Laki</label>
                        <input type="radio" name="jenis_kelamin" id="perempuan" value="perempuan" <?= ($row_data['jenis_kelamin'] == 'perempuan') ? 'checked' : '' ?>>
                        <label for="perempuan">Perempuan</label>
                    </div>
                </div>

                <!-- Tanggal Lahir -->
                <div class="flex flex-col gap-3">
                    <label for="tgl_lahir">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" id="tgl_lahir" class="border p-2 rounded-lg bg-gray-100 placeholder:text-gray-400" value="<?= $row_data['tgl_lahir']?>">
                </div>

                <!-- Alamat -->
                <div class="flex flex-col gap-3">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" id="alamat" placeholder="Masukkan Alamat Sesuai KK"
                        class="border p-2 rounded-lg bg-gray-100 placeholder:text-gray-400" value="<?= $row_data['alamat']?>">
                </div>

                <!-- No HP -->
                <div class="flex flex-row gap-3  mb-3">
                    <div class="flex flex-col gap-3 w-full">
                        <label for="no_hp">No HP</label>
                        <input type="number" name="no_hp" id="no_hp" placeholder="Masukkan No HP..." class="border p-2 rounded-lg bg-gray-100 placeholder:text-gray-400" value="<?= $row_data['no_hp']?>">
                    </div>
                    <div class="flex flex-col gap-3 w-full">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="Masukkan Email..." class="border p-2 rounded-lg bg-gray-100 placeholder:text-gray-400" value="<?= $row_data['email']?>">
                    </div>
                </div>
                
                <!-- Button Submt -->
                <button type="submit"
                class="p-3 text-white font-medium bg-[#3B82F6] hover:bg-[#2563EB] rounded-lg">
                Kirim Data
            </button>
            </form>
        </div>
    </section>

</body>
</html>