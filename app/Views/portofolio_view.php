<!-- Extend the layout template -->
<?= $this->extend('layout/template') ?>

<!-- Start content section -->
<?= $this->section('content') ?>

<div class="bg-white shadow-lg rounded-lg overflow-hidden">
    <div class="p-6 sm:p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Portofolio</h1>

        <?php if (empty($portofolio)): ?>
            <p class="text-gray-600">Belum ada data portofolio.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($portofolio as $proyek): ?>
                    <!-- Portfolio Card -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-200 bg-gray-50">
                        <img class="w-full h-48 object-cover"
                             src="<?= esc($proyek->gambar_proyek) ?: 'https://placehold.co/600x400?text=Tidak+Ada+Gambar' ?>"
                             alt="Gambar Proyek <?= esc($proyek->nama_proyek) ?>">
                        
                        <div class="p-5">
                            <h2 class="text-xl font-semibold text-gray-800"><?= esc($proyek->nama_proyek) ?></h2>
                            <p class="text-gray-600 mt-2 mb-4 text-sm leading-relaxed"><?= esc($proyek->deskripsi) ?></p>
                            
                            <?php if (!empty($proyek->link_proyek)): ?>
                                <a href="<?= esc($proyek->link_proyek) ?>"
                                   target="_blank"
                                   class="inline-flex items-center text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                    <i class="fas fa-external-link-alt mr-2"></i> Lihat Proyek
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- End Portfolio Card -->
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>
