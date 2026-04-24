<?php
include 'function/connect.php'
    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body>

    <!-- Navbar -->
    <?php include 'components/navbar.php'; ?>

    <!-- Home Section -->
    <section class="" id="beranda">
        <!-- Hero Section -->
        <div class="flex flex-col justify-center items-center py-20 h-[80vh] gap-5">
            <h1>Pendataan Sekolah Lebih Mudah & Cepat</h1>
            <p class="w-1/2 text-center">Sitem digital yang efisien untuk pengumpulan data pendidikan yang terstruktur dan aman. Didesign untuk
                kemudahan akses bagi seluruh institusi pendidikan</p>
            <a href="#form" class="p-4 rounded-lg bg-[#3B82F6] text-white no-underline text-xl font-extrabold">
                Isi Data Sekarang
            </a>
        </div>
    </section>

    <!-- Tentang Section -->
    <section class="bg-[#EAECEE] py-20 px-20" id="tentang">
        <h1 class="text-center font-3xl font-extrabold mb-10">Tentang Sistem Kami</h1>
        <!-- Container -->
        <div class="flex flex-row gap-5">

            <!-- Container Kiri -->
            <div class="w-1/2 flex flex-col gap-3 justify-center">
                <p><span class="font-bold">DataAman</span> hadir sebagai solusi modern untuk mengatasi hambatan
                    birokrasi dalam pengumpulan
                    data siswa/i sekolah. Kami memprioritaskan integrasi data dan kemudahan penggunaan bagi seluruh staf
                    administrasi</p>

                <!-- Fitur Fitur -->
                <div class="flex flex-col">
                    <!-- fitur 1 -->
                    <div class="flex flex-row justify-center items-center gap-3">
                        <!-- Icon -->
                        <div class="bg-blue-500/30 p-3 rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-gauge-icon lucide-gauge">
                                <path d="m12 14 4-4" />
                                <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                            </svg>
                        </div>
                        <!-- Deskripsi Fitur -->
                        <div class="flex flex-col justify-center">
                            <p><span class="font-bold">Proses cepat dan mudah</span><br>Hanya butuh beberapa menih untuk
                                melengkapi seluruh informasi sekolah anda.</p>
                        </div>
                    </div>

                    <!-- fitur 2 -->
                    <div class="flex flex-row justify-center items-center gap-3">
                        <!-- Icon -->
                        <div class="bg-blue-500/30 p-3 rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-users-icon lucide-users">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <path d="M16 3.128a4 4 0 0 1 0 7.744" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <circle cx="9" cy="7" r="4" />
                            </svg>
                        </div>
                        <!-- Deskripsi Fitur -->
                        <div class="flex flex-col justify-center">
                            <p><span class="font-bold">Dapat diakses semua kalangan</span><br>Antarmuka yang ramah
                                pengguna, mudah dipahami bahkan bahkan untuk pengguna yang awam sekalipun.</p>
                        </div>
                    </div>

                    <!-- fitur 3 -->
                    <div class="flex flex-row justify-center items-center gap-3">
                        <!-- Icon -->
                        <div class="bg-blue-500/30 p-3 rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-shield-check-icon lucide-shield-check">
                                <path
                                    d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </div>
                        <!-- Deskripsi Fitur -->
                        <div class="flex flex-col justify-center">
                            <p><span class="font-bold">Data terstruktur</span><br>Data yang terstruktur dengan baik
                                memudahkan pengelolaan dan analisis data.</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Container Kanan -->
            <div class="flex items-center justify-center w-1/2">
                <img src="asset\image\server-image.png" alt="Server Image" class="rounded-lg shadow-lg">
            </div>
        </div>
    </section>

    <!-- Section Form -->
    <section class="py-20 px-20" id="form">
        <div class="flex flex-col justify-center items-center">
            <div class="mb-5">
                <h1 class="text-center font-2xl font-bold mb-2">Formulir Data Sekolah</h1>
                <p>Silahkan lengkapi formulir di bawah ini dengan data yang valid</p>
            </div>
            <form action="function\add.php" method="post" class="container p-5 rounded-2xl border flex flex-col gap-3">
                <!-- Nama Lengkap -->
                <div class="mb-3 flex flex-col gap-3">
                    <label for="nama_lengkap">Nama Lengkap: </label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" placeholder="Masukkan Nama Lengkap..."
                        class="p-3 border rounded-xl bg-gray-100 placeholder:text-gray-400">
                </div>
                <!-- Jenis Kelamin -->
                <div class="flex flex-col gap-3">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <div class="flex flex-row gap-3">
                        <input type="radio" name="jenis_kelamin" id="laki_laki" value="laki_laki">
                        <label for="laki_laki">Laki Laki</label>
                        <input type="radio" name="jenis_kelamin" id="perempuan" value="perempuan">
                        <label for="perempuan">Perempuan</label>
                    </div>
                </div>

                <!-- Tanggal Lahir -->
                <div class="flex flex-col gap-3">
                    <label for="tgl_lahir">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" id="tgl_lahir" class="border p-2 rounded-lg bg-gray-100 placeholder:text-gray-400">
                </div>

                <!-- Alamat -->
                <div class="flex flex-col gap-3">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" id="alamat" placeholder="Masukkan Alamat Sesuai KK"
                        class="border p-2 rounded-lg bg-gray-100 placeholder:text-gray-400">
                </div>

                <!-- No HP -->
                <div class="flex flex-row gap-3  mb-3">
                    <div class="flex flex-col gap-3 w-full">
                        <label for="no_hp">No HP</label>
                        <input type="number" name="no_hp" id="no_hp" placeholder="Masukkan No HP..." class="border p-2 rounded-lg bg-gray-100 placeholder:text-gray-400">
                    </div>
                    <div class="flex flex-col gap-3 w-full">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="Masukkan Email..." class="border p-2 rounded-lg bg-gray-100 placeholder:text-gray-400">
                    </div>
                </div>
                
                <!-- Button Submt -->
                <button type="submit" name="add"
                class="p-3 text-white font-medium bg-[#3B82F6] hover:bg-[#2563EB] rounded-lg">
                Kirim Data
            </button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'components/footer.php'; ?>
</body>

</html>