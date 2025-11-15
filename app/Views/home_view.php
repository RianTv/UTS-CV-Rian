<!-- Extend layout utama -->
<?= $this->extend('layout/template') ?>

<!-- Section konten utama -->
<?= $this->section('content') ?>

<!-- Card Utama -->
<div class="bg-white shadow-2xl rounded-2xl overflow-hidden fade-in border border-gray-200">
    <div class="md:flex">

        <!-- Bagian Kiri -->
        <div class="md:w-1/3 bg-gradient-to-b from-gray-800 to-gray-700 text-white p-8 text-center md:text-left">

            <h1 class="text-3xl font-bold mt-2">
                <?= $biodata->nama ?? 'Rian Alpriyanda Kurniawan' ?>
            </h1>

            <p class="text-indigo-300 text-lg font-medium mt-1">
                <?= $biodata->profesi ?? 'FrondEnd dan BackEnd Developer' ?>
            </p>

            <hr class="my-6 border-gray-600">

            <h2 class="text-xl font-semibold mb-4 text-indigo-300">Kontak</h2>
            <div class="space-y-3 text-gray-200">

                <?php if (!empty($biodata->email)): ?>
                    <div class="flex items-center justify-center md:justify-start">
                        <i class="fas fa-envelope w-6 text-indigo-400"></i>
                        <span class="ml-3"><?= $biodata->email ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($biodata->telepon)): ?>
                    <div class="flex items-center justify-center md:justify-start">
                        <i class="fas fa-phone w-6 text-indigo-400"></i>
                        <span class="ml-3"><?= $biodata->telepon ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($biodata->alamat)): ?>
                    <div class="flex items-center justify-center md:justify-start">
                        <i class="fas fa-map-marker-alt w-6 text-indigo-400"></i>
                        <span class="ml-3"><?= $biodata->alamat ?></span>
                    </div>
                <?php endif; ?>

            </div>

            <div class="flex justify-center md:justify-start space-x-5 mt-4">

                <?php if (!empty($biodata->linkedin_url)): ?>
                    <a href="<?= $biodata->linkedin_url ?>" target="_blank" class="text-indigo-400 hover:text-white transition">
                        <i class="fab fa-linkedin fa-lg"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($biodata->github_url)): ?>
                    <a href="<?= $biodata->github_url ?>" target="_blank" class="text-indigo-400 hover:text-white transition">
                        <i class="fab fa-github fa-lg"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($biodata->google_url)): ?>
                    <a href="<?= $biodata->google_url ?>" target="_blank" class="text-indigo-400 hover:text-white transition">
                        <i class="fab fa-google fa-lg"></i>
                    </a>
                <?php endif; ?>

            </div>
        </div>

        <!-- Bagian Kanan -->
        <div class="md:w-2/3 p-8 bg-white">

            <h2 class="text-3xl font-bold text-gray-800 mb-4 border-b-4 border-indigo-500 inline-block pb-2">
                Tentang Saya
            </h2>

            <div class="text-gray-700 leading-relaxed text-justify space-y-4">
                <?= $biodata->tentang_saya ?? 'Deskripsi tentang saya belum diisi.' ?>
            </div>

            <!-- Info Singkat -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Pendidikan -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-indigo-600 mb-2">
                        <i class="fas fa-user-graduate mr-2"></i>Pendidikan
                    </h3>

                    <?php if (!empty($pendidikan)): ?>
                        <?php foreach ($pendidikan as $p): ?>
                            <p class="text-gray-700 font-medium">
                                <?= esc($p->jenjang) ?> - <?= esc($p->nama_institusi) ?>
                            </p>
                            <p class="text-sm text-gray-500 mb-2">
                                <?= esc($p->tahun_mulai) ?> - <?= esc($p->tahun_selesai) ?>
                            </p>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-600">Universitas Muhammadiyah Sukabumi 2023-2027</p>
                    <?php endif; ?>
                </div>

                <!-- Pengalaman -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-indigo-600 mb-2">
                        <i class="fas fa-briefcase mr-2"></i>Pengalaman
                    </h3>

                    <?php if (!empty($pengalaman)): ?>
                        <?php foreach ($pengalaman as $xp): ?>
                            <p class="text-gray-700 font-medium">
                                <?= esc($xp->posisi) ?> — <?= esc($xp->perusahaan) ?>
                            </p>
                            <p class="text-sm text-gray-500 mb-2">
                                <?= esc($xp->tahun_mulai) ?> - <?= esc($xp->tahun_selesai) ?>
                            </p>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-600">Junior Web Developer Internship PT. Mayora</p>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Tombol -->
            <div class="mt-10">
                <a href="<?= base_url('/portofolio') ?>" class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white font-medium rounded-lg shadow hover:bg-indigo-700 transition">
                    <i class="fas fa-folder-open mr-2"></i> Lihat Portofolio
                </a>

                <a href="<?= base_url('/keahlian') ?>" class="ml-3 inline-flex items-center px-5 py-3 border border-indigo-600 text-indigo-600 font-medium rounded-lg hover:bg-indigo-50 transition">
                    <i class="fas fa-lightbulb mr-2"></i> Keahlian Saya
                </a>
            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>
