<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Libraries\KitchenCatalog;
$statusFilter = $statusFilter ?? '';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Riwayat Pesanan</h1>
            <p class="text-xs text-gray-500 mt-0.5">Pantau status pesanan dan detail pengiriman Anda (<?= (int) ($allOrdersCount ?? 0) ?> pesanan)</p>
        </div>

        <form action="<?= base_url('pesanan') ?>" method="get" class="flex items-center bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs">
            <?php if ($statusFilter !== ''): ?>
                <input type="hidden" name="status" value="<?= esc($statusFilter) ?>">
            <?php endif; ?>
            <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400 mr-2"></i>
            <input type="text" name="cari" value="<?= esc($searchOrder ?? '') ?>" placeholder="Cari nomor pesanan atau produk..." class="bg-transparent outline-none w-48 sm:w-56">
        </form>
    </div>

    <!-- Status Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        <?php
        $tabs = [
            '' => 'Semua',
            'Menunggu Pembayaran' => 'Menunggu Pembayaran',
            'Diproses' => 'Diproses',
            'Dikirim' => 'Dikirim',
            'Selesai' => 'Selesai',
            'Dibatalkan' => 'Dibatalkan',
        ];
        foreach ($tabs as $val => $label):
            $active = strcasecmp($statusFilter, $val) === 0;
        ?>
            <a href="<?= base_url('pesanan' . ($val !== '' ? '?status=' . urlencode($val) : '')) ?>"
               class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition <?= $active ? 'bg-brand-dark text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' ?>">
                <?= esc($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($orders)): ?>
        <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center space-y-3">
            <i data-lucide="clipboard-list" class="w-10 h-10 text-gray-300 mx-auto"></i>
            <p class="text-sm font-bold text-gray-900">Belum ada pesanan yang sesuai</p>
            <a href="<?= base_url('katalog') ?>" class="inline-block bg-brand-dark text-white text-xs font-bold px-4 py-2.5 rounded-xl">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($orders as $order): ?>
                <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-base font-extrabold text-gray-900">#<?= esc($order['id']) ?></h2>
                                <span class="bg-brand-goldLight text-brand-gold text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase">
                                    <?= esc($order['status']) ?>
                                </span>
                                <?php if (! empty($order['payment_status'])): ?>
                                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase <?= $order['payment_status'] === 'Tervalidasi' ? 'bg-emerald-100 text-emerald-800' : ($order['payment_status'] === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') ?>">
                                        Bayar: <?= esc($order['payment_status']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                <?= esc($order['date']) ?> • <?= esc($order['payment_method']) ?> • Penerima: <strong class="text-gray-700"><?= esc($order['recipient']) ?></strong>
                            </p>
                        </div>
                        <div class="sm:text-right">
                            <div class="text-[10px] font-bold text-gray-400 uppercase">Total</div>
                            <div class="text-lg font-extrabold text-brand-gold"><?= esc(KitchenCatalog::formatRupiah($order['total'])) ?></div>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs">
                        <?php foreach (($order['items'] ?? []) as $item): ?>
                            <div class="flex justify-between gap-4">
                                <span class="text-gray-700 font-medium">
                                    <?= esc($item['name']) ?> <span class="text-gray-400">× <?= (int) $item['qty'] ?></span>
                                    <?php if (! empty($item['engraving'])): ?>
                                        <span class="text-brand-gold text-[11px]">(Grafir: <?= esc($item['engraving']) ?>)</span>
                                    <?php endif; ?>
                                </span>
                                <span class="font-bold text-gray-900 shrink-0"><?= esc(KitchenCatalog::formatRupiah($item['price'] * $item['qty'])) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <a href="<?= base_url('konfirmasi-pembayaran/' . urlencode($order['id'])) ?>" class="text-xs font-bold text-brand-gold hover:underline">
                            Lihat Detail Pesanan &rarr;
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
