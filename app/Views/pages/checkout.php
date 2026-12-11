<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Libraries\KitchenCatalog;
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-gray-900">Checkout Pesanan</h1>
        <p class="text-xs text-gray-500 mt-0.5">Periksa alamat pengiriman dan pilih metode pembayaran</p>
    </div>

    <form action="<?= base_url('checkout/proses') ?>" method="post" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <?= csrf_field() ?>

        <div class="lg:col-span-8 space-y-6">
            <!-- Alamat Pengiriman -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-gray-900 flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-brand-gold"></i>
                        <span>Alamat Pengiriman</span>
                    </h2>
                    <a href="<?= base_url('keranjang') ?>" class="text-xs font-bold text-brand-gold hover:underline">Ubah</a>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 text-xs space-y-1">
                    <div class="font-extrabold text-gray-900"><?= esc($shippingInfo['nama_penerima'] ?? '-') ?></div>
                    <div class="text-gray-600"><?= esc($shippingInfo['no_hp'] ?? '-') ?></div>
                    <div class="text-gray-600"><?= esc($shippingInfo['alamat'] ?? '-') ?></div>
                </div>
            </div>

            <!-- Metode Pembayaran -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-3">
                <h2 class="text-sm font-extrabold text-gray-900">Pilih Metode Pembayaran</h2>

                <?php
                $methods = [
                    ['value' => 'va', 'title' => 'Transfer Bank Virtual Account', 'desc' => 'Verifikasi otomatis (BCA, Mandiri, BNI, BRI)'],
                    ['value' => 'qris', 'title' => 'QRIS', 'desc' => 'Scan QR dari aplikasi e-wallet atau mobile banking'],
                    ['value' => 'cod', 'title' => 'Bayar di Tempat / Termin', 'desc' => 'Pembayaran saat unit diterima di lokasi'],
                ];
                foreach ($methods as $idx => $m): ?>
                    <label class="flex items-start gap-3 border border-gray-200 rounded-xl p-4 cursor-pointer hover:border-brand-gold transition">
                        <input type="radio" name="payment_method" value="<?= esc($m['value']) ?>" <?= $idx === 0 ? 'checked' : '' ?> class="mt-0.5 accent-amber-700">
                        <div>
                            <div class="text-xs font-extrabold text-gray-900"><?= esc($m['title']) ?></div>
                            <div class="text-[11px] text-gray-500 mt-0.5"><?= esc($m['desc']) ?></div>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>

            <!-- Upload Grafir -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
                <div>
                    <h2 class="text-sm font-extrabold text-gray-900 flex items-center gap-2">
                        <i data-lucide="sparkles" class="w-4 h-4 text-brand-gold"></i>
                        <span>Unggah Desain Grafir Logo (Opsional)</span>
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Unggah logo atau desain grafir yang ingin dicetak pada peralatan dapur Anda (PNG, JPG, SVG, PDF).</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">File Desain Grafir</label>
                        <input type="file" name="file_grafir" accept=".png,.jpg,.jpeg,.svg,.pdf,.ai" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2 text-xs outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-dark file:text-white cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Catatan Posisi / Teks Grafir</label>
                        <input type="text" name="catatan_grafir_order" placeholder="Contoh: Cetak di sisi depan kanan" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-brand-gold">
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Pesanan -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h2 class="text-base font-extrabold text-gray-900">Ringkasan Pesanan</h2>

            <div class="divide-y divide-gray-100 space-y-2 text-xs">
                <?php foreach (($items ?? []) as $item): ?>
                    <div class="pt-2 first:pt-0 flex justify-between gap-2">
                        <div>
                            <div class="font-bold text-gray-900"><?= esc($item['name']) ?></div>
                            <div class="text-[11px] text-gray-500"><?= (int) $item['qty'] ?> × <?= esc(KitchenCatalog::formatRupiah($item['price'])) ?></div>
                        </div>
                        <div class="font-bold text-gray-900 shrink-0"><?= esc(KitchenCatalog::formatRupiah($item['line_total'])) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="border-t border-gray-100 pt-3 space-y-2 text-xs">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-bold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($subtotal ?? 0)) ?></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>PPN (11%)</span>
                    <span class="font-bold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($tax ?? 0)) ?></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Ongkos Kirim</span>
                    <span class="font-bold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($shippingFee ?? 0)) ?></span>
                </div>
                <div class="flex justify-between text-sm font-extrabold text-gray-900 border-t border-gray-100 pt-2">
                    <span>Total Pembayaran</span>
                    <span class="text-brand-gold"><?= esc(KitchenCatalog::formatRupiah($grandTotal ?? 0)) ?></span>
                </div>
            </div>

            <button type="submit" class="w-full bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 transition cursor-pointer">
                <i data-lucide="lock" class="w-4 h-4"></i>
                <span>Bayar Sekarang</span>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
