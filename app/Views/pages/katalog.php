<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <?= $this->include('partials/alerts') ?>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-2xl border border-gray-200 p-5">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900">Katalog Peralatan Dapur</h1>
            <p class="text-xs text-gray-500 mt-0.5">
                Menampilkan <?= count($products ?? []) ?> produk
                <?php if (! empty($searchQuery)): ?>
                    untuk pencarian "<strong><?= esc($searchQuery) ?></strong>"
                <?php endif; ?>
            </p>
        </div>

        <form action="<?= base_url('katalog') ?>" method="get" class="flex flex-wrap items-center gap-2">
            <?php if (! empty($searchQuery)): ?>
                <input type="hidden" name="q" value="<?= esc($searchQuery) ?>">
            <?php endif; ?>
            <select name="kategori" onchange="this.form.submit()" class="bg-gray-100 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-gray-700 outline-none">
                <option value="">Semua Kategori</option>
                <?php foreach (($categories ?? []) as $cat): ?>
                    <option value="<?= esc($cat['slug']) ?>" <?= ($activeCategory ?? '') === $cat['slug'] ? 'selected' : '' ?>>
                        <?= esc($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="urut" onchange="this.form.submit()" class="bg-gray-100 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-gray-700 outline-none">
                <option value="">Urutkan: Default</option>
                <option value="termurah" <?= ($activeSort ?? '') === 'termurah' ? 'selected' : '' ?>>Harga Termurah</option>
                <option value="termahal" <?= ($activeSort ?? '') === 'termahal' ? 'selected' : '' ?>>Harga Termahal</option>
            </select>
            <?php if (! empty($activeCategory) || ! empty($searchQuery) || ! empty($activeSort)): ?>
                <a href="<?= base_url('katalog') ?>" class="text-xs font-bold text-brand-gold hover:underline px-2">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($products)): ?>
        <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center space-y-3">
            <i data-lucide="package-search" class="w-10 h-10 text-gray-400 mx-auto"></i>
            <h2 class="text-base font-extrabold text-gray-900">Produk tidak ditemukan</h2>
            <p class="text-xs text-gray-500">Coba gunakan kata kunci lain atau lihat semua kategori produk kami.</p>
            <a href="<?= base_url('katalog') ?>" class="inline-flex items-center gap-1.5 bg-brand-dark text-white text-xs font-bold px-4 py-2.5 rounded-xl">
                Lihat Semua Produk
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($products as $p): ?>
                <?= view('partials/product_card', ['p' => $p]) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
