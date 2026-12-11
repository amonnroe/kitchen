<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">
    <?= $this->include('partials/alerts') ?>

    <!-- Hero & Category Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <aside class="lg:col-span-3">
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                <div class="bg-brand-dark text-white px-4 py-3 text-xs font-bold tracking-wider uppercase flex items-center gap-2">
                    <i data-lucide="menu" class="w-4 h-4"></i>
                    <span>Kategori Produk</span>
                </div>
                <ul class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
                    <?php foreach (($categories ?? []) as $cat): ?>
                        <li>
                            <a href="<?= base_url('katalog?kategori=' . urlencode($cat['slug'])) ?>" class="flex items-center justify-between px-4 py-3 hover:bg-gray-50 hover:text-brand-gold transition">
                                <span class="flex items-center gap-2.5">
                                    <i data-lucide="<?= esc($cat['icon']) ?>" class="w-4 h-4 text-gray-400"></i>
                                    <span><?= esc($cat['name']) ?></span>
                                </span>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-gray-400"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <div class="lg:col-span-9 flex flex-col justify-between gap-5">
            <!-- Hero Banner -->
            <div class="relative rounded-2xl overflow-hidden bg-gray-900 min-h-[280px] flex items-center p-8 sm:p-10 text-white">
                <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1400&q=80" alt="Commercial Kitchen" class="absolute inset-0 w-full h-full object-cover opacity-35">
                <div class="relative z-10 max-w-xl space-y-4">
                    <span class="inline-flex items-center gap-1.5 bg-brand-gold text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                        Perlengkapan Dapur Komersial & Kafe
                    </span>
                    <h1 class="text-2xl sm:text-4xl font-extrabold leading-tight">
                        Solusi Peralatan Dapur Restoran & Kafe
                    </h1>
                    <p class="text-xs sm:text-sm text-gray-200 leading-relaxed">
                        Peralatan dapur stainless steel food-grade, mesin kopi komersial, serta layanan kustomisasi grafir logo untuk bisnis kuliner Anda.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="<?= base_url('katalog') ?>" class="bg-brand-gold hover:bg-amber-800 text-white text-xs font-bold px-5 py-3 rounded-xl inline-flex items-center gap-2 transition">
                            <span>Lihat Katalog</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="<?= base_url('kustomisasi-grafir') ?>" class="bg-white hover:bg-gray-100 text-gray-900 text-xs font-bold px-5 py-3 rounded-xl inline-flex items-center gap-2 transition">
                            <i data-lucide="sparkles" class="w-4 h-4 text-brand-gold"></i>
                            <span>Kustomisasi Grafir</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3 Core Benefits -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-gray-200 p-4 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-brand-goldLight text-brand-gold flex items-center justify-center shrink-0">
                        <i data-lucide="tag" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-gray-900">Harga Grosir</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Diskon otomatis untuk pembelian jumlah tertentu.</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-200 p-4 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gray-900 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-gray-900">Grafir Logo</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Personalisasi logo bisnis pada produk pilihan.</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-gray-200 p-4 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gray-100 text-gray-800 flex items-center justify-center shrink-0">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-gray-900">Garansi Resmi</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">Dukungan servis dan suku cadang resmi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Produk Unggulan dengan Filter Dinamis -->
    <section id="katalog-unggulan" class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900">Produk Unggulan</h2>
                <p class="text-xs text-gray-500 mt-0.5">Pilihan peralatan dapur terbaik untuk kafe, restoran, dan bakery</p>
            </div>
            <div class="flex items-center gap-2 overflow-x-auto pb-1" id="homeFilterTabs">
                <button type="button" data-filter="all" class="filter-btn px-4 py-1.5 rounded-lg bg-brand-dark text-white text-xs font-bold cursor-pointer">Semua</button>
                <?php foreach (array_slice($categories ?? [], 0, 4) as $cat): ?>
                    <button type="button" data-filter="<?= esc($cat['slug']) ?>" class="filter-btn px-4 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 text-xs font-semibold cursor-pointer whitespace-nowrap">
                        <?= esc($cat['short']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="homeProductGrid">
            <?php foreach (($products ?? []) as $p): ?>
                <?= view('partials/product_card', ['p' => $p]) ?>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('#homeFilterTabs .filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        document.querySelectorAll('#homeFilterTabs .filter-btn').forEach(b => {
            b.className = 'filter-btn px-4 py-1.5 rounded-lg bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 text-xs font-semibold cursor-pointer whitespace-nowrap';
        });
        btn.className = 'filter-btn px-4 py-1.5 rounded-lg bg-brand-dark text-white text-xs font-bold cursor-pointer whitespace-nowrap';

        document.querySelectorAll('#homeProductGrid > div').forEach(card => {
            card.style.display = (filter === 'all' || card.dataset.category === filter) ? '' : 'none';
        });
    });
});
</script>
<?= $this->endSection() ?>
