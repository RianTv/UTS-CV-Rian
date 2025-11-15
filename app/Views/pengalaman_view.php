<!-- Extend layout utama -->
<?= $this->extend('layout/template') ?>

<!-- Section konten -->
<?= $this->section('content') ?>

<div class="bg-white shadow-2xl rounded-2xl overflow-hidden fade-in border border-gray-200">
    <div class="p-8 sm:p-10">
        <!-- Judul Halaman -->
        <div class="flex items-center space-x-3 mb-8">
            <i class="fas fa-briefcase text-indigo-600 text-3xl"></i>
            <h1 class="text-3xl font-bold text-gray-900">Riwayat Pengalaman</h1>
        </div>

        <!-- Timeline Pengalaman -->
        <div class="relative border-l-4 border-indigo-500 pl-8 space-y-10">
            
            <?php if (empty($pengalaman)): ?>
                <p class="text-gray-600 italic">Belum ada data riwayat pengalaman yang tersedia.</p>
            <?php else: ?>
                <?php foreach ($pengalaman as $p): ?>
                    <!-- Item Timeline -->
                    <div class="relative group">
                        <!-- Titik Timeline -->
                        <div class="absolute -left-5 top-2 w-4 h-4 bg-indigo-500 rounded-full ring-4 ring-indigo-100 transition-transform group-hover:scale-110"></div>
                        
                        <!-- Card Pengalaman -->
                        <div class="bg-gray-50 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                            <h2 class="text-2xl font-semibold text-gray-800"><?= esc($p->posisi) ?></h2>
                            <p class="text-lg text-indigo-600 font-medium"><?= esc($p->nama_perusahaan) ?></p>
                            <p class="text-sm text-gray-500 mt-1"><?= esc($p->tahun_mulai) ?> - <?= esc($p->tahun_selesai) ?></p>

                            <?php if (!empty($p->deskripsi)): ?>
                                <p class="text-gray-700 mt-3 leading-relaxed border-t border-gray-200 pt-3">
                                    <?= esc($p->deskripsi) ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($p->lokasi)): ?>
                                <p class="text-sm text-gray-500 mt-2">
                                    <i class="fas fa-map-marker-alt text-indigo-500 mr-1"></i>
                                    <?= esc($p->lokasi) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
