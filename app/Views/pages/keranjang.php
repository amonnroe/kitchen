<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Libraries\KitchenCatalog;
$subtotal = (int) ($subtotal ?? 0);
$shippingFee = (int) ($shippingFee ?? 0);
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <?= $this->include('partials/alerts') ?>

    <h1 class="text-2xl font-extrabold text-gray-900">Keranjang Belanja</h1>

    <?php if (empty($cartItems)): ?>
        <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center space-y-4">
            <i data-lucide="shopping-cart" class="w-12 h-12 text-gray-300 mx-auto"></i>
            <h2 class="text-lg font-extrabold text-gray-900">Keranjang Anda masih kosong</h2>
            <p class="text-xs text-gray-500">Jelajahi katalog peralatan dapur kami untuk mulai berbelanja.</p>
            <a href="<?= base_url('katalog') ?>" class="inline-flex items-center gap-2 bg-brand-dark text-white text-xs font-bold px-5 py-3 rounded-xl">
                <span>Belanja Sekarang</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left: Cart Items -->
            <div class="lg:col-span-8 space-y-4">
                <div class="bg-white rounded-2xl border border-gray-200 p-6 divide-y divide-gray-100">
                    <?php foreach ($cartItems as $item): $p = $item['product']; ?>
                        <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row gap-4">
                            <img src="<?= esc($p['img']) ?>" alt="<?= esc($p['name']) ?>" class="w-full sm:w-28 h-24 rounded-xl object-cover bg-gray-100 shrink-0">

                            <div class="flex-1 space-y-1.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="text-[10px] font-bold text-gray-400">SKU: <?= esc($p['sku']) ?></span>
                                        <h3 class="text-sm font-extrabold text-gray-900">
                                            <a href="<?= base_url('produk/' . strtolower($p['sku'])) ?>" class="hover:text-brand-gold"><?= esc($p['name']) ?></a>
                                        </h3>
                                    </div>
                                    <a href="<?= base_url('keranjang/hapus/' . strtolower($p['sku'])) ?>" class="text-gray-400 hover:text-red-600 p-1" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </a>
                                </div>

                                <?php if (! empty($item['engraving'])): ?>
                                    <div class="inline-block bg-brand-goldLight text-brand-gold text-[10px] font-bold px-2.5 py-1 rounded">
                                        Grafir: <?= esc($item['engraving']) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="text-xs font-bold <?= $item['is_wholesale'] ? 'text-brand-gold' : 'text-gray-700' ?>">
                                    <?= esc(KitchenCatalog::formatRupiah($item['unit_price'])) ?> / unit
                                    <?php if ($item['is_wholesale']): ?>
                                        <span class="ml-1 text-[10px] bg-amber-100 text-brand-gold px-2 py-0.5 rounded">Harga Grosir Aktif</span>
                                    <?php endif; ?>
                                </div>

                                <div class="flex items-center justify-between pt-2">
                                    <form action="<?= base_url('keranjang/update') ?>" method="post" class="flex items-center border border-gray-200 rounded-lg">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="sku" value="<?= esc($p['sku']) ?>">
                                        <button type="submit" name="qty" value="<?= max(0, $item['qty'] - 1) ?>" class="px-2.5 py-1 text-xs font-bold hover:bg-gray-100 cursor-pointer">-</button>
                                        <span class="px-3 py-1 text-xs font-extrabold"><?= (int) $item['qty'] ?></span>
                                        <button type="submit" name="qty" value="<?= $item['qty'] + 1 ?>" class="px-2.5 py-1 text-xs font-bold hover:bg-gray-100 cursor-pointer">+</button>
                                    </form>
                                    <div class="text-right">
                                        <div class="text-[10px] text-gray-400">Subtotal</div>
                                        <div class="text-sm font-extrabold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($item['line_total'])) ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right: Shipping & Summary -->
            <form action="<?= base_url('keranjang/checkout') ?>" method="post" class="lg:col-span-4 bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
                <?= csrf_field() ?>
                <h2 class="text-base font-extrabold text-gray-900">Informasi Pengiriman & Ringkasan</h2>

                <div class="space-y-3">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Nama Penerima</label>
                        <input type="text" name="nama_penerima" required value="<?= esc($shippingInfo['nama_penerima'] ?? '') ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Nomor Telepon</label>
                        <input type="text" name="no_hp" required value="<?= esc($shippingInfo['no_hp'] ?? '') ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" rows="2" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-medium outline-none"><?= esc($shippingInfo['alamat'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4 space-y-2 text-xs">
                    <div class="flex justify-between text-gray-600">
                        <span>Total Barang (<?= (int) ($totalQty ?? 0) ?> unit)</span>
                        <span class="font-bold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($subtotal)) ?></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Estimasi Ongkir</span>
                        <span class="font-bold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($shippingFee)) ?></span>
                    </div>
                    <div class="flex justify-between text-sm font-extrabold text-gray-900 border-t border-gray-100 pt-2">
                        <span>Total Sementara</span>
                        <span class="text-brand-gold"><?= esc(KitchenCatalog::formatRupiah($subtotal + $shippingFee)) ?></span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 transition cursor-pointer">
                    <span>Lanjut ke Checkout</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
