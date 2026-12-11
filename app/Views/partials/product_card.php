<?php
use App\Libraries\KitchenCatalog;

/** @var array $p */
$skuSlug = strtolower($p['sku']);
?>
<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden flex flex-col justify-between hover:shadow-md transition" data-category="<?= esc($p['category']) ?>">
    <div>
        <a href="<?= base_url('produk/' . $skuSlug) ?>" class="block relative h-52 bg-gray-100 overflow-hidden">
            <img src="<?= esc($p['img']) ?>" alt="<?= esc($p['name']) ?>" class="w-full h-full object-cover hover:scale-105 transition duration-300">
            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                <span class="bg-brand-dark text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase"><?= esc($p['badge']) ?></span>
                <?php if (! empty($p['engrave_ready'])): ?>
                    <span class="bg-brand-gold text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase">Siap Grafir</span>
                <?php endif; ?>
            </div>
            <span class="absolute bottom-2.5 right-2.5 bg-white/95 text-gray-700 text-[10px] font-bold px-2 py-0.5 rounded border border-gray-200">
                <?= esc($p['sku']) ?>
            </span>
        </a>

        <div class="p-5">
            <div class="flex items-center gap-1 text-amber-500 text-xs mb-1.5">
                <span>★</span>
                <span class="text-gray-700 font-bold text-[11px]"><?= esc($p['rating']) ?></span>
                <span class="text-gray-400 text-[11px]">(<?= (int) $p['reviews'] ?> ulasan)</span>
            </div>

            <a href="<?= base_url('produk/' . $skuSlug) ?>" class="text-sm font-extrabold text-gray-900 hover:text-brand-gold line-clamp-2 leading-snug">
                <?= esc($p['name']) ?>
            </a>
            <p class="text-xs text-gray-500 mt-1.5 line-clamp-2 leading-relaxed">
                <?= esc($p['desc']) ?>
            </p>

            <div class="mt-4 bg-gray-50 rounded-xl p-3 border border-gray-100 space-y-1">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500">Harga Satuan</span>
                    <span class="font-bold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($p['price'])) ?></span>
                </div>
                <div class="flex items-center justify-between text-[11px]">
                    <span class="text-gray-500">Grosir (&ge; <?= (int) $p['wholesale_min'] ?> unit)</span>
                    <span class="font-extrabold text-brand-gold"><?= esc(KitchenCatalog::formatRupiah($p['wholesale_price'])) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="px-5 pb-5 flex gap-2">
        <button type="button" onclick="addToCart('<?= esc($p['sku']) ?>')" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-900 text-xs font-bold py-2.5 px-3 rounded-xl flex items-center justify-center gap-1.5 transition cursor-pointer">
            <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
            <span>+ Keranjang</span>
        </button>
        <a href="<?= base_url('keranjang/tambah/' . $skuSlug . '?buy_now=1') ?>" class="flex-1 bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold py-2.5 px-3 rounded-xl flex items-center justify-center gap-1.5 transition">
            <span>Pesan Sekarang</span>
        </a>
    </div>
</div>
