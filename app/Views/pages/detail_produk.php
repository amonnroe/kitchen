<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Libraries\KitchenCatalog;
/** @var array $product */
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">
    <?= $this->include('partials/alerts') ?>

    <!-- Breadcrumb -->
    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
        <div class="flex items-center gap-2">
            <a href="<?= base_url('/') ?>" class="hover:text-gray-900">Beranda</a>
            <span>&rsaquo;</span>
            <a href="<?= base_url('katalog?kategori=' . urlencode($product['category'])) ?>" class="hover:text-gray-900"><?= esc($product['category_name']) ?></a>
            <span>&rsaquo;</span>
            <span class="font-bold text-gray-900"><?= esc($product['name']) ?></span>
        </div>
        <span class="font-bold text-gray-600 bg-gray-100 px-3 py-1 rounded-md">SKU: <?= esc($product['sku']) ?></span>
    </div>

    <!-- Main Product Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left: Gallery & Details -->
        <div class="lg:col-span-7 space-y-5">
            <div class="relative rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 aspect-[4/3]">
                <img id="mainProductImg" src="<?= esc($product['img']) ?>" alt="<?= esc($product['name']) ?>" class="w-full h-full object-cover">
                <div class="absolute top-4 left-4 flex gap-2">
                    <span class="bg-brand-dark text-white text-[10px] font-bold px-3 py-1 rounded uppercase"><?= esc($product['badge']) ?></span>
                    <?php if (! empty($product['engrave_ready'])): ?>
                        <span class="bg-brand-gold text-white text-[10px] font-bold px-3 py-1 rounded uppercase">Siap Grafir</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (! empty($product['gallery']) && count($product['gallery']) > 1): ?>
                <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                    <?php foreach ($product['gallery'] as $idx => $thumb): ?>
                        <button type="button" onclick="document.getElementById('mainProductImg').src='<?= esc($thumb['img']) ?>'" class="relative rounded-xl overflow-hidden border-2 <?= $idx === 0 ? 'border-brand-gold' : 'border-gray-200' ?> aspect-square cursor-pointer">
                            <img src="<?= esc($thumb['img']) ?>" alt="<?= esc($thumb['label']) ?>" class="w-full h-full object-cover">
                            <span class="absolute bottom-1 left-1 right-1 bg-black/70 text-white text-[10px] font-semibold py-0.5 rounded text-center"><?= esc($thumb['label']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Tabs: Deskripsi & Spesifikasi -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
                <div class="flex gap-2 border-b border-gray-100 pb-3">
                    <button type="button" onclick="switchTab('desc', this)" class="tab-btn px-4 py-2 rounded-lg bg-brand-dark text-white text-xs font-bold cursor-pointer">Deskripsi</button>
                    <button type="button" onclick="switchTab('specs', this)" class="tab-btn px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold cursor-pointer">Spesifikasi</button>
                </div>

                <div id="tab-desc" class="tab-panel space-y-2">
                    <h3 class="text-sm font-extrabold text-gray-900">Tentang Produk</h3>
                    <p class="text-xs text-gray-600 leading-relaxed"><?= esc($product['desc']) ?></p>
                    <div class="pt-2 text-xs text-gray-600">
                        <span class="font-bold text-gray-900">Garansi:</span> <?= esc($product['warranty']) ?>
                    </div>
                </div>

                <div id="tab-specs" class="tab-panel hidden">
                    <dl class="divide-y divide-gray-100 text-xs">
                        <?php foreach (($product['specs'] ?? []) as $label => $value): ?>
                            <div class="py-2.5 flex justify-between gap-4">
                                <dt class="text-gray-500 font-medium"><?= esc($label) ?></dt>
                                <dd class="text-gray-900 font-bold text-right"><?= esc($value) ?></dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Right: Pricing & Add to Cart -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
                <div>
                    <div class="flex items-center gap-1.5 text-amber-500 text-xs mb-1.5">
                        <span>★</span>
                        <span class="font-bold text-gray-800"><?= esc($product['rating']) ?></span>
                        <span class="text-gray-400">(<?= (int) $product['reviews'] ?> ulasan)</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 leading-snug"><?= esc($product['name']) ?></h1>
                </div>

                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-500">Harga Satuan</span>
                        <span class="text-lg font-extrabold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($product['price'])) ?></span>
                    </div>
                    <div class="flex items-center justify-between text-xs border-t border-gray-200 pt-2">
                        <span class="text-gray-600 font-semibold">Harga Grosir (&ge; <?= (int) $product['wholesale_min'] ?> unit)</span>
                        <span class="text-sm font-extrabold text-brand-gold"><?= esc(KitchenCatalog::formatRupiah($product['wholesale_price'])) ?> / unit</span>
                    </div>
                </div>

                <form action="<?= base_url('keranjang/tambah') ?>" method="post" class="space-y-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="sku" value="<?= esc($product['sku']) ?>">

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Jumlah Unit</label>
                        <div class="inline-flex items-center border border-gray-300 rounded-xl overflow-hidden">
                            <button type="button" onclick="adjustQty(-1)" class="px-3.5 py-2 text-sm font-bold hover:bg-gray-100 cursor-pointer">-</button>
                            <input type="number" id="qtyInput" name="qty" value="1" min="1" class="w-14 text-center text-sm font-extrabold outline-none">
                            <button type="button" onclick="adjustQty(1)" class="px-3.5 py-2 text-sm font-bold hover:bg-gray-100 cursor-pointer">+</button>
                        </div>
                    </div>

                    <?php if (! empty($product['engrave_ready'])): ?>
                        <div id="grafir">
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Catatan Grafir Logo / Teks (Opsional)</label>
                            <input type="text" id="engravingInput" name="engraving" placeholder="Contoh: Logo Kafe Senja (Gratis)" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-brand-gold">
                        </div>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <button type="button" onclick="addDetailToCart('<?= esc($product['sku']) ?>')" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-900 text-xs font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 transition cursor-pointer">
                            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            <span>Tambah Keranjang</span>
                        </button>
                        <button type="submit" name="buy_now" value="1" class="w-full bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 transition cursor-pointer">
                            <span>Pesan Sekarang</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Produk Terkait -->
    <?php if (! empty($relatedProducts)): ?>
        <section class="space-y-4 pt-4">
            <h2 class="text-lg font-extrabold text-gray-900">Produk Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($relatedProducts as $p): ?>
                    <?= view('partials/product_card', ['p' => $p]) ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function adjustQty(delta) {
    const input = document.getElementById('qtyInput');
    input.value = Math.max(1, (parseInt(input.value, 10) || 1) + delta);
}
function addDetailToCart(sku) {
    const qty = parseInt(document.getElementById('qtyInput')?.value, 10) || 1;
    const engraving = document.getElementById('engravingInput')?.value || '';
    addToCart(sku, qty, engraving);
}
function switchTab(name, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
    document.getElementById('tab-' + name).classList.remove('hidden');
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.className = 'tab-btn px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold cursor-pointer';
    });
    btn.className = 'tab-btn px-4 py-2 rounded-lg bg-brand-dark text-white text-xs font-bold cursor-pointer';
}
</script>
<?= $this->endSection() ?>
