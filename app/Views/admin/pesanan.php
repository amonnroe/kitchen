<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
use App\Libraries\KitchenCatalog;
$paymentFilter = $paymentFilter ?? '';
?>
<div class="flex flex-wrap items-center gap-2">
    <?php foreach (['' => 'Semua', 'Menunggu Validasi' => 'Menunggu Validasi', 'Tervalidasi' => 'Tervalidasi', 'Ditolak' => 'Ditolak'] as $val => $label): ?>
        <a href="<?= base_url('admin/pesanan' . ($val !== '' ? '?bayar=' . urlencode($val) : '')) ?>"
           class="px-4 py-2 rounded-xl text-xs font-bold transition <?= $paymentFilter === $val ? 'bg-brand-dark text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' ?>">
            <?= esc($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if (empty($orders)): ?>
    <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center text-xs text-gray-500">
        Belum ada pesanan pada filter ini.
    </div>
<?php else: ?>
    <div class="space-y-4">
        <?php foreach ($orders as $o): ?>
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-100 pb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-base font-extrabold text-gray-900">#<?= esc($o['nomor_pesanan']) ?></span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold <?= $o['status_pembayaran'] === 'Tervalidasi' ? 'bg-emerald-100 text-emerald-800' : ($o['status_pembayaran'] === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') ?>">
                                Bayar: <?= esc($o['status_pembayaran']) ?>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-800">
                                Order: <?= esc($o['status_pesanan']) ?>
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            Pembeli: <strong class="text-gray-800"><?= esc($o['nama_penerima'] ?: ($o['nama_lengkap'] ?? '-')) ?></strong>
                            • Metode: <?= esc($o['metode_pembayaran']) ?>
                            • <?= esc(date('d M Y H:i', strtotime((string) $o['created_at']))) ?>
                        </p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Alamat: <?= esc($o['alamat_penerima'] ?? '-') ?></p>
                        <?php if (! empty($o['file_grafir']) || ! empty($o['catatan_grafir'])): ?>
                            <p class="text-[11px] text-brand-gold font-semibold mt-1">
                                Grafir Pesanan: <?= esc($o['catatan_grafir'] ?: 'File desain terlampir') ?>
                                <?php if (! empty($o['file_grafir'])): ?>
                                    — <a href="<?= base_url($o['file_grafir']) ?>" target="_blank" class="underline font-bold">Lihat / Unduh File Grafir</a>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="md:text-right">
                        <div class="text-[10px] font-bold text-gray-400 uppercase">Total Tagihan</div>
                        <div class="text-lg font-extrabold text-brand-gold"><?= esc(KitchenCatalog::formatRupiah($o['total_harga'])) ?></div>
                    </div>
                </div>

                <!-- Items -->
                <div class="space-y-1.5 text-xs">
                    <?php foreach (($o['items'] ?? []) as $it): ?>
                        <div class="flex justify-between">
                            <span class="text-gray-700">
                                <?= esc($it['nama_produk'] ?? 'Produk') ?> (<?= esc($it['kode_sku'] ?? '-') ?>) × <?= (int) $it['qty'] ?>
                                <?php if (! empty($it['catatan_grafir'])): ?>
                                    <span class="text-brand-gold font-semibold">[Grafir: <?= esc($it['catatan_grafir']) ?>]</span>
                                <?php endif; ?>
                            </span>
                            <span class="font-bold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($it['harga_satuan'] * $it['qty'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Admin Actions -->
                <div class="pt-3 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-2">
                        <?php if ($o['status_pembayaran'] !== 'Tervalidasi'): ?>
                            <form action="<?= base_url('admin/pesanan/validasi/' . $o['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl cursor-pointer transition">
                                    ✓ Validasi Pembayaran
                                </button>
                            </form>
                        <?php endif; ?>
                        <?php if ($o['status_pembayaran'] === 'Menunggu Validasi'): ?>
                            <form action="<?= base_url('admin/pesanan/tolak/' . $o['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-3.5 py-2 rounded-xl cursor-pointer transition">
                                    ✕ Tolak
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <form action="<?= base_url('admin/pesanan/status/' . $o['id']) ?>" method="post" class="flex flex-wrap items-center gap-2">
                        <?= csrf_field() ?>
                        <select name="status_pesanan" class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none">
                            <?php foreach (['Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $st): ?>
                                <option value="<?= esc($st) ?>" <?= $o['status_pesanan'] === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" name="catatan_admin" value="<?= esc($o['catatan_admin'] ?? '') ?>" placeholder="Catatan / Resi..." class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs outline-none w-40">
                        <button type="submit" class="bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold px-3.5 py-2 rounded-xl cursor-pointer transition">
                            Update Status
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
