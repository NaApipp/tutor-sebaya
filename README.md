# DataAman - Sistem Pendataan Sekolah 🏫

DataAman adalah aplikasi sistem informasi berbasis **Web (PHP Native)** yang bertujuan untuk memudahkan dan mempercepat proses pendataan siswa di lingkup institusi pendidikan. Sistem ini menyediakan fitur manajemen data secara terpusat agar lebih efisien, transparan, dan aman, lengkap dengan UI/UX yang modern serta responsif menggunakan **Tailwind CSS**.

---

## 🚀 Fitur Utama (CRUD)

Aplikasi ini sudah mencakup fitur pengolahan data inti (Create, Read, Update, Delete) yang dinamis pada tabel database siswa:

1. **Create (Tambah Data)**
   Aplikasi menyediakan formulir pendaftaran interaktif di mana pengguna (atau calon siswa) dapat menginput biodata pribadi seperti Nama, Jenis Kelamin, Tanggal Lahir, Alamat, No HP, dan Email.
2. **Read (Lihat Data)**
   Sistem menampilkan daftar informasi seluruh siswa yang terdaftar dalam bentuk tabel responsif. Tabel ini mudah dibaca dan dieksplorasi di perangkat desktop maupun *mobile*.
3. **Update (Ubah Data)**
   Staf administrasi dapat memperbaiki kesalahan input/mengubah informasi profil data siswa melalui form mode edit. Nilai (data lama) dari profil tersebut akan langsung diisikan ulang secara otomatis (auto-filled) ke dalam form.
4. **Delete (Hapus Data)**
   Menyediakan tombol aksi hapus, lengkap dengan dialog konfirmasi (*confirmation box*) Javascript untuk menghindari penghapusan data secara tidak sengaja.

---

## 🛠️ Teknologi yang Digunakan

*   **Backend:** PHP (Native / Procedural)
*   **Database:** MySQL (DBMS)
*   **Frontend:** HTML5
*   **Styling & UI:** [Tailwind CSS v4](https://tailwindcss.com/) via CDN
*   **Server Lokal:** Laragon / XAMPP 

---

## 📂 Struktur Direktori (*Code Structure*)
Berikut merupakan rancangan tata letak dari kode program aplikasi ini:

```text
📁 joki_php_native_061
├── 📁 asset
│   ├── 📁 css           # Berisi file CSS custom seperti index style (scroll-behavior dll)
│   └── 📁 image         # Logo website, hero image, dan aset gambar lainnya
├── 📁 components
│   ├── navbar.php       # Komponen navbar global (Tailwind + JS Menu Toggle)
│   └── footer.php       # Komponen footer global
├── 📁 function
│   ├── connect.php      # Konfigurasi koneksi MySQL Server (Konektor Database)
│   ├── add.php          # Logika (Logic) eksekusi penambahan data (INSERT) 
│   ├── edit.php         # Logika (Logic) eksekusi pembaruan data (UPDATE)
│   └── delete.php       # Logika (Logic) eksekusi penghapusan data (DELETE)
├── index.php            # Halaman utama (Beranda, Informasi Sistem, dsb)
├── form.php             # Halaman pengisian form / pendaftaran siswa
├── list_data.php        # Halaman tabel manajemen daftar siswa
├── ubah.php             # Halaman form edit/update khusus untuk 1 siswa
└── README.md            # Dokumentasi Project (File ini)
```

---

## 🗄️ Konfigurasi Database

Agar aplikasi dapat berjalan di ekosistem lokal Anda, pastikan database sudah terpasang. Konfigurasi bawaan koneksi mengatur untuk menembak tabel di **`localhost`**, username `root`, dan tanpa ada password.

### Skema Tabel (`tb_datasiswa`)

1. Buat database baru di MySQL dengan nama: **`db_sekolah`**
2. Buat tabel bernama **`tb_datasiswa`** (atau Anda bisa import sintaks SQL di bawah ini pada PhpMyAdmin / alat Database Client milik Anda).

```sql
CREATE DATABASE IF NOT EXISTS db_sekolah;
USE db_sekolah;

CREATE TABLE `tb_datasiswa` (
  `id_siswa` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(150) NOT NULL,
  `jenis_kelamin` varchar(30) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`id_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

*(Catatan: Anda bisa mengubah parameter localhost, root, dan password pada file bawaan `function/connect.php` disesuaikan dengan konfigurasi sistem komputer Anda).*

---

## 🖥️ Panduan Instalasi & Menjalankan Aplikasi

Berikut adalah tahapan dasar menjalankan proyek ini di *Local Environment*:

1. **Unduh/Clone Repository**: Download seluruh baris kode dan letakkan ke folder direktori Web Server Anda. 
   - Pengguna **Laragon**: letakkan file di dalam folder `C:\laragon\www\joki_php_native_061`
   - Pengguna **XAMPP**: letakkan file di dalam folder `C:\xampp\htdocs\joki_php_native_061`
2. **Nyalakan Server & Database**: Buka Panel kontrol Laragon/XAMPP Anda, kemudian start Apache/Nginx service dan MySQL (Database).
3. **Konfigurasi Database**: Ikuti instruksi pada bagian [Konfigurasi Database](#-konfigurasi-database) di atas untuk membuat wadah basis datanya di PHPMyAdmin.
4. **Jalankan Aplikasi**: Buka browser (Chrome, Edge, Firefox, dll), dan navigasikan menuju address bar:  
   `http://localhost/joki_php_native_061` atau menggunakan virtual host (contoh: `http://joki_php_native_061.test`).

---

## 🔥 Catatan Tweak Tambahan
Aplikasi ini sudah diprogram dan diperbaiki dari sisi perbaikan minor (*Minor Fixes*):
* **Tailwind UI Component**: Sistem ini sudah tidak lagi mencampur sintaks `React/Jsx` (contoh: *className*, *<Image>*, dsb). Seluruh file telah direbuild menggunakan eksekusi native HTML.
* **Ternary Operator Form**: Form `ubah.php` bersifat *smart-select*. Menggunakan Ternary operators dari PHP Native untuk mengecek status Enum database, agar input Radio-Button dapat ter-select secara proaktif dari rekam database sebelumnya.
* **Routing Bug Fix**: Bug di mana tag navigasi *Action Form* dan Delete parameters gagal mengeksekusi parameter `id_siswa` telah di-resolve agar komunikasi front-end ke tabel terhubung solid.

---
*Dibuat untuk memudahkan Pendataan Sekolah Digital dengan UI menawan.*
