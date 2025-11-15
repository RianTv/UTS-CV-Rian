<!-- Extend the layout template -->
<?= $this->extend('layout/template') ?>

<!-- Start content section -->
<?= $this->section('content') ?>

<div class="bg-white shadow-lg rounded-lg overflow-hidden">
    <div class="p-6 sm:p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Keahlian</h1>

        <?php if (empty($keahlian)): ?>
            <p class="text-gray-600">Belum ada data keahlian.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($keahlian as $k): ?>
                    <!-- Skill Card -->
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-800"><?= esc($k->nama_keahlian) ?></h2>
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                <?= esc($k->level_keahlian) ?>
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 mt-2"><?= esc($k->kategori) ?></p>
                    </div>
                    <!-- End Skill Card -->
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>
