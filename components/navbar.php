<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Project Tittle -->
    <title>Navbar</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <nav class="bg-white shadow-lg ">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="index.php" class="flex items-center gap-3">
                    <img class="rounded-lg" src="asset\image\image.png" alt="logo" width="50" height="50">
                    <span class="text-lg font-bold text-black">DataAman</span>
                </a>

                <!-- Menu -->
                <div class="space-x-4 hidden md:flex">
                    <a href="index.php#beranda" class="text-black font-medium hover:underline">Beranda</a>
                    <a href="index.php#tentang" class="text-black font-medium hover:underline">Tentang</a>
                    <a href="index.php#form" class="text-black font-medium hover:underline">Form</a>
                </div>

                <div class="hidden md:flex">
                    <a href="./list_data.php"
                        class="text-white font-bold bg-[#3B82F6] hover:bg-[#2563EB] px-3 py-2 rounded no-underline">
                        Lihat Data</a>
                </div>
                <!-- Mobile button -->
                <div class="md:hidden">
                    <button id="menu-btn" class="focus:outline-none">
                        ☰
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden px-4 pb-4">
            <a href="index.php#beranda" class="block py-2">Beranda</a>
            <a href="index.php#tentang" class="block py-2">Tentang</a>
            <a href="index.php#form" class="block py-2">Isi Data</a>
            <a href="./list_data.php" class="block py-2">Lihat Data</a>
        </div>
    </nav>

    <script>
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

</body>

</html>