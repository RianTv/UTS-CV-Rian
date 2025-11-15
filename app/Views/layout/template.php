<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV <?= $biodata->nama ?? 'Mahasiswa' ?></title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f9fafb;
        }
        /* Animasi fade-in untuk konten */
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Styling untuk link navigasi */
        .nav-link {
            @apply text-white hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-all;
        }
        .nav-link-active {
            @apply bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-3 py-2 rounded-md text-sm font-semibold shadow-md;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 fixed w-full z-10 top-0 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo/Nama -->
                <div class="flex items-center space-x-3">
                    <i class="fa-solid fa-user-tie text-indigo-400 text-xl"></i>
                    <a href="<?= base_url('/') ?>" class="text-white text-xl font-bold tracking-wide">
                        <?= $biodata->nama ?? 'CV Rian' ?>
                    </a>
                </div>

                <!-- Menu Navigasi -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <?php $uri = service('uri')->getSegment(1); ?>
                        <a href="<?= base_url('/') ?>" class="<?= ($uri == '') ? 'nav-link-active' : 'nav-link' ?>"><i class="fa-solid fa-house mr-1"></i> Home</a>
                        <a href="<?= base_url('/pendidikan') ?>" class="<?= ($uri == 'pendidikan') ? 'nav-link-active' : 'nav-link' ?>"><i class="fa-solid fa-graduation-cap mr-1"></i> Pendidikan</a>
                        <a href="<?= base_url('/pengalaman') ?>" class="<?= ($uri == 'pengalaman') ? 'nav-link-active' : 'nav-link' ?>"><i class="fa-solid fa-briefcase mr-1"></i> Pengalaman</a>
                        <a href="<?= base_url('/keahlian') ?>" class="<?= ($uri == 'keahlian') ? 'nav-link-active' : 'nav-link' ?>"><i class="fa-solid fa-lightbulb mr-1"></i> Keahlian</a>
                        <a href="<?= base_url('/portofolio') ?>" class="<?= ($uri == 'portofolio') ? 'nav-link-active' : 'nav-link' ?>"><i class="fa-solid fa-folder-open mr-1"></i> Portofolio</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section (Opsional) -->
    <header class="pt-24 bg-gradient-to-b from-gray-800 to-gray-700 text-white">
        <div class="max-w-4xl mx-auto text-center py-12 fade-in">
            <img src="<?= $biodata->foto ?? base_url('uploads/fotoSaya.jpg') ?>" alt="Foto Profil" class="w-32 h-32 mx-auto rounded-full shadow-lg border-4 border-indigo-400">
            <h1 class="text-3xl font-bold mt-4"><?= $biodata->nama ?? 'Rian Alpriyanda Kurniawan' ?></h1>
            <p class="text-gray-300 text-lg mt-2"><?= $biodata->jabatan ?? 'Mahasiswa Informatika' ?></p>
            <div class="flex justify-center space-x-4 mt-4">
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="container mx-auto max-w-6xl py-10 px-6 fade-in">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 text-center py-5 mt-10 border-t border-gray-700">
        <p class="text-sm">&copy; <?= date('Y') ?> <span class="text-indigo-400 font-semibold"><?= $biodata->nama ?? 'Rian Alpriyanda Kurniawan' ?></span>. All Rights Reserved.</p>
    </footer>

</body>
</html>
