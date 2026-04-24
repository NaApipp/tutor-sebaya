<?php include 'function/connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <div class="flex flex-col justify-center items-center">
        <h1 class="text-center font-3xl font-extrabold mb-2">Database Siswa Terdaftar</h1>
        <h3 class="text-center font-xl font-medium mb-2">Kelola data siswa seluruh civitas akademika dengan transparasi dan efisiensi tinggi melalui dashbor menajemen terpadu</h3>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-8 pb-12 overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 shadow-md rounded-lg overflow-hidden">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-left font-semibold">Id Siswa</th>
                    <th class="py-3 px-4 text-left font-semibold">Nama Lengkap</th>
                    <th class="py-3 px-4 text-left font-semibold">Alamat</th>
                    <th class="py-3 px-4 text-left font-semibold">Jenis Kelamin</th>
                    <th class="py-3 px-4 text-left font-semibold">Tanggal Lahir</th>
                    <th class="py-3 px-4 text-left font-semibold">No HP</th>
                    <th class="py-3 px-4 text-left font-semibold">Email</th>
                    <th class="py-3 px-4 text-center font-semibold text-nowrap">Tindakan</th>
                </tr>
            </thead>
            
            <tbody class="divide-y divide-gray-200">
                <?php 
                // Buat koneksi ke database
                $database = mysqli_connect("localhost", "root", "", "db_sekolah");
               // Jalankan query
                $sql = "SELECT * FROM tb_datasiswa";
                $query = mysqli_query($database, $sql);

                while ($siswa = mysqli_fetch_array($query)) {
                    echo "<tr class='hover:bg-gray-50 transition-colors'>";
                        echo "<td class='py-3 px-4'>".$siswa['id_siswa']."</td>";
                        echo "<td class='py-3 px-4'>".$siswa['nama_lengkap']."</td>";
                        echo "<td class='py-3 px-4'>".$siswa['alamat']."</td>";
                        echo "<td class='py-3 px-4'>".$siswa['jenis_kelamin']."</td>";
                        echo "<td class='py-3 px-4'>".$siswa['tgl_lahir']."</td>";
                        echo "<td class='py-3 px-4'>".$siswa['no_hp']."</td>";
                        echo "<td class='py-3 px-4'>".$siswa['email']."</td>";
                        echo "<td class='py-3 px-4 text-center space-x-2 text-nowrap'>";
                        echo "<a href='ubah.php?id_siswa=".$siswa['id_siswa']."'>Edit</a> | ";
                        echo "<a href='function/delete.php?id_siswa=".$siswa['id_siswa']."'>Hapus</a>";
                        echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>