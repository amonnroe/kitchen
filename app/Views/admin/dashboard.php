<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
use App\Libraries\KitchenCatalog;
?>
<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-[11px] font-bold text-gray-400 uppercase">Menunggu Validasi Bayar</div>
        <div class="text-2xl font-extrabold text-amber-600 mt-1"><?= (int) ($stats['pendingPayments'] ?? 0) ?> Pesanan</div>
        <a href="<?= base_url('admin/pesanan?bayar=Menunggu+Validasi') ?>" class="text-[11px] font-bold text-brand-gold hover:underline mt-2 inline-block">Validasi Sekarang &rarr;</a>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-[11px] font-bold text-gray-400 uppercase">Pendapatan Tervalidasi</div>
        <div class="text-2xl font-extrabold text-emerald-600 mt-1"><?= esc(KitchenCatalog::formatRupiah($stats['revenue'] ?? 0)) ?></div>
        <div class="text-[11px] text-gray-500 mt-2">Total <?= (int) ($stats['totalOrders'] ?? 0) ?> pesanan masuk</div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-[11px] font-bold text-gray-400 uppercase">Total Produk</div>
        <div class="text-2xl font-extrabold text-gray-900 mt-1"><?= (int) ($stats['totalProducts'] ?? 0) ?> Item</div>
        <a href="<?= base_url('admin/produk') ?>" class="text-[11px] font-bold text-brand-gold hover:underline mt-2 inline-block">Kelola Produk &rarr;</a>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <div class="text-[11px] font-bold text-gray-400 uppercase">Tiket Purna Jual Aktif</div>
        <div class="text-2xl font-extrabold text-gray-900 mt-1"><?= (int) ($stats['activeTickets'] ?? 0) ?> Tiket</div>
        <a href="<?= base_url('admin/layanan') ?>" class="text-[11px] font-bold text-brand-gold hover:underline mt-2 inline-block">Lihat Tiket &rarr;</a>
    </div>
</div>

<!-- Quick Role Switch Banner -->
<div class="bg-white rounded-2xl border border-gray-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-sm font-extrabold text-gray-900">Mode Simulasi Pembelian (Switch Role)</h2>
        <p class="text-xs text-gray-500 mt-0.5">Beralih ke halaman toko untuk menguji tambah ke keranjang, checkout, dan pembayaran secara langsung.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= base_url('/') ?>" class="bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">Buka Beranda Toko</a>
        <a href="<?= base_url('katalog') ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold px-4 py-2.5 rounded-xl transition">Buka Katalog</a>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-sm font-extrabold text-gray-900">Pesanan Terbaru</h2>
        <a href="<?= base_url('admin/pesanan') ?>" class="text-xs font-bold text-brand-gold hover:underline">Lihat Semua &rarr;</a>
    </div>

    <?php if (empty($recentOrders)): ?>
        <p class="text-xs text-gray-500 py-4">Belum ada pesanan masuk.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[11px] text-gray-400 uppercase border-b border-gray-100">
                    <tr>
                        <th class="py-2.5 pr-4">Nomor PO</th>
                        <th class="py-2.5 pr-4">Pembeli</th>
                        <th class="py-2.5 pr-4">Total</th>
                        <th class="py-2.5 pr-4">Pembayaran</th>
                        <th class="py-2.5">Status Pesanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($recentOrders as $o): ?>
                        <tr>
                            <td class="py-3 pr-4 font-extrabold text-gray-900">#<?= esc($o['nomor_pesanan']) ?></td>
                            <td class="py-3 pr-4 text-gray-700"><?= esc($o['nama_penerima'] ?: ($o['nama_lengkap'] ?? '-')) ?></td>
                            <td class="py-3 pr-4 font-bold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($o['total_harga'])) ?></td>
                            <td class="py-3 pr-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold <?= $o['status_pembayaran'] === 'Tervalidasi' ? 'bg-emerald-100 text-emerald-800' : ($o['status_pembayaran'] === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') ?>">
                                    <?= esc($o['status_pembayaran']) ?>
                                </span>
                            </td>
                            <td class="py-3 font-semibold text-gray-700"><?= esc($o['status_pesanan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
