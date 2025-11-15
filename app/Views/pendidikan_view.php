<!-- Extend the layout template -->
<?= $this->extend('layout/template') ?>

<!-- Start content section -->
<?= $this->section('content') ?>

<div class="bg-white shadow-lg rounded-lg overflow-hidden">
    <div class="p-6 sm:p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Riwayat Pendidikan</h1>

        <?php if (empty($pendidikan)): ?>
            <p class="text-gray-600">Belum ada data pendidikan.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6">
                <?php foreach ($pendidikan as $p): ?>
                    <div class="bg-gray-50 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 border border-gray-200">

                        <!-- Nama institusi -->
                        <h2 class="text-2xl font-semibold text-gray-800">
                            <?= esc($p->nama_institusi) ?>
                        </h2>

                        <!-- Jenjang + Jurusan -->
                        <p class="text-lg text-indigo-600 font-medium mt-1">
                            <?= esc($p->jenjang) ?> — <?= esc($p->jurusan) ?>
                        </p>

                        <!-- Tahun mulai – selesai -->
                        <p class="text-sm text-gray-500 mt-1">
                            <?= esc($p->tahun_mulai) ?> - <?= esc($p->tahun_selesai) ?>
                        </p>

                        <!-- IPK -->
                        <?php if (!empty($p->ipk)): ?>
                            <p class="text-gray-700 mt-3">
                                <span class="font-semibold text-indigo-600">IPK:</span>
                                <?= esc($p->ipk) ?>
                            </p>
                        <?php endif; ?>

                        <!-- Deskripsi -->
                        <?php if (!empty($p->deskripsi)): ?>
                            <p class="text-gray-600 mt-3 leading-relaxed">
                                <?= esc($p->deskripsi) ?>
                            </p>
                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- End content section -->
<?= $this->endSection() ?>
