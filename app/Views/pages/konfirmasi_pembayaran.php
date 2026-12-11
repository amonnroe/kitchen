<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
use App\Libraries\KitchenCatalog;
?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <?php if (empty($order)): ?>
        <div class="bg-white rounded-2xl border border-gray-200 p-8 text-center space-y-3">
            <h1 class="text-lg font-extrabold text-gray-900">Data pesanan tidak ditemukan</h1>
            <a href="<?= base_url('pesanan') ?>" class="inline-flex items-center gap-2 bg-brand-dark text-white text-xs font-bold px-4 py-2.5 rounded-xl">
                Lihat Riwayat Pesanan
            </a>
        </div>
    <?php else: ?>
        <?php
        $orderStatus = $order['status'] ?? 'Menunggu Pembayaran';
        $paymentStatus = $order['payment_status'] ?? 'Menunggu Validasi';
        $isCancelled = ($orderStatus === 'Dibatalkan' || $paymentStatus === 'Ditolak');

        // Hitung tahap aktif (1..5) selaras dengan opsi admin:
        // Status Pembayaran: Menunggu Validasi | Tervalidasi | Ditolak
        // Status Pesanan: Menunggu Pembayaran | Diproses | Dikirim | Selesai | Dibatalkan
        $currentStep = 2; // default: Menunggu Validasi Pembayaran
        if ($paymentStatus === 'Tervalidasi' || in_array($orderStatus, ['Diproses', 'Dikirim', 'Selesai'], true)) {
            $currentStep = 3;
        }
        if ($orderStatus === 'Dikirim') {
            $currentStep = 4;
        }
        if ($orderStatus === 'Selesai') {
            $currentStep = 6; // semua 5 tahap selesai
        }

        $steps = [
            [
                'num' => 1,
                'title' => '1. Konfirmasi Pesanan',
                'sub' => $order['date'],
                'icon' => 'check',
            ],
            [
                'num' => 2,
                'title' => '2. Validasi Pembayaran',
                'sub' => $paymentStatus === 'Tervalidasi' ? 'Pembayaran Tervalidasi' : ($paymentStatus === 'Ditolak' ? 'Pembayaran Ditolak' : 'Menunggu Validasi Admin'),
                'icon' => 'credit-card',
            ],
            [
                'num' => 3,
                'title' => '3. Diproses & Grafir',
                'sub' => $orderStatus === 'Diproses' ? 'Sedang Berlangsung' : ($currentStep > 3 ? 'Selesai Diproses' : 'Menunggu Antrean'),
                'icon' => 'refresh-cw',
            ],
            [
                'num' => 4,
                'title' => '4. Pengiriman Kargo',
                'sub' => $orderStatus === 'Dikirim' ? 'Dalam Perjalanan' : ($currentStep > 4 ? 'Telah Dikirim' : 'Menunggu Pengiriman'),
                'icon' => 'truck',
            ],
            [
                'num' => 5,
                'title' => '5. Selesai Diterima',
                'sub' => $orderStatus === 'Selesai' ? 'Pesanan Selesai' : 'Estimasi Tiba di Lokasi',
                'icon' => 'package-check',
            ],
        ];
        ?>

        <!-- Breadcrumb -->
        <div class="text-[11px] font-bold text-gray-500 uppercase tracking-wider flex items-center gap-2">
            <a href="<?= base_url('pesanan') ?>" class="hover:text-gray-900">Riwayat Pesanan</a>
            <span>/</span>
            <span class="text-brand-gold">Detail & Progres #<?= esc($order['id']) ?></span>
        </div>

        <!-- Main Tracking Card (mirip referensi monitoring) -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 space-y-6">
            <!-- Header Info -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-5">
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-brand-dark text-amber-400 flex items-center justify-center shrink-0">
                        <i data-lucide="package" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-lg sm:text-xl font-extrabold text-gray-900">#<?= esc($order['id']) ?></h1>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase <?= $isCancelled ? 'bg-red-100 text-red-700' : ($orderStatus === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-brand-goldLight text-brand-gold') ?>">
                                <?= esc($orderStatus) ?>
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            Dibuat: <strong class="text-gray-700"><?= esc($order['date']) ?></strong>
                            &nbsp;•&nbsp; Penerima: <strong class="text-gray-700"><?= esc($order['recipient']) ?></strong>
                            &nbsp;•&nbsp; Metode: <strong class="text-gray-700"><?= esc($order['payment_method']) ?></strong>
                        </p>
                    </div>
                </div>
                <div class="sm:text-right">
                    <div class="text-[10px] font-bold text-gray-400 uppercase">TOTAL</div>
                    <div class="text-xl font-extrabold text-brand-gold"><?= esc(KitchenCatalog::formatRupiah($order['total'])) ?></div>
                </div>
            </div>

            <!-- Progress Header -->
            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-extrabold uppercase tracking-wider">
                <span class="text-gray-600">Pelacakan Alur Kerja & Progres Pesanan</span>
                <span class="text-brand-gold">
                    Status Bayar: <?= esc($paymentStatus) ?>
                </span>
            </div>

            <?php if ($isCancelled): ?>
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3 text-xs text-red-700">
                    <i data-lucide="x-circle" class="w-5 h-5 shrink-0 text-red-600"></i>
                    <div>
                        <div class="font-extrabold">Pesanan <?= esc($orderStatus) ?> (Pembayaran: <?= esc($paymentStatus) ?>)</div>
                        <p class="mt-0.5">Silakan hubungi admin atau buat pesanan baru jika terjadi kesalahan pembayaran.</p>
                    </div>
                </div>
            <?php else: ?>
                <!-- Horizontal 5-Step Progress Stepper -->
                <div class="grid grid-cols-1 sm:grid-cols-5 gap-4 pt-2">
                    <?php foreach ($steps as $idx => $step):
                        $isDone = $step['num'] < $currentStep;
                        $isActive = $step['num'] === $currentStep;
                        $isLast = $idx === count($steps) - 1;
                    ?>
                        <div class="relative flex sm:flex-col items-start sm:items-center gap-3 sm:gap-2.5 sm:text-center">
                            <!-- Connecting line on desktop -->
                            <?php if (! $isLast): ?>
                                <div class="hidden sm:block absolute top-4 left-1/2 w-full h-0.5 <?= $isDone ? 'bg-brand-gold' : 'bg-gray-200' ?>"></div>
                            <?php endif; ?>

                            <!-- Step Node -->
                            <div class="relative z-10 w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition
                                <?= $isDone ? 'bg-brand-gold text-white' : ($isActive ? 'bg-brand-dark text-amber-400 ring-4 ring-amber-100' : 'bg-gray-100 text-gray-400 border border-gray-200') ?>">
                                <?php if ($isDone): ?>
                                    <i data-lucide="check" class="w-4 h-4"></i>
                                <?php else: ?>
                                    <i data-lucide="<?= esc($step['icon']) ?>" class="w-4 h-4"></i>
                                <?php endif; ?>
                            </div>

                            <!-- Step Labels -->
                            <div class="space-y-0.5">
                                <div class="text-xs font-extrabold <?= $isDone || $isActive ? 'text-gray-900' : 'text-gray-400' ?>">
                                    <?= esc($step['title']) ?>
                                </div>
                                <div class="text-[11px] <?= $isActive ? 'font-bold text-brand-gold' : ($isDone ? 'text-gray-500' : 'text-gray-400') ?>">
                                    <?= esc($step['sub']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (! empty($order['catatan_admin'])): ?>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 text-xs text-amber-900 flex items-start gap-2.5">
                    <i data-lucide="info" class="w-4 h-4 text-brand-gold shrink-0 mt-0.5"></i>
                    <div>
                        <span class="font-extrabold">Catatan Admin / Resi:</span>
                        <span><?= esc($order['catatan_admin']) ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2.5 pt-2 border-t border-gray-100">
                <button type="button" onclick="window.print()" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold px-4 py-2.5 rounded-xl inline-flex items-center gap-1.5 cursor-pointer transition">
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                    <span>Cetak Invoice</span>
                </button>
                <a href="<?= base_url('purna-jual') ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold px-4 py-2.5 rounded-xl inline-flex items-center gap-1.5 transition">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-brand-gold"></i>
                    <span>Klaim Garansi / Purna Jual</span>
                </a>
                <a href="<?= base_url('pesanan') ?>" class="ml-auto bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
                    &larr; Kembali ke Riwayat
                </a>
            </div>
        </div>

        <!-- Order Details -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h2 class="text-sm font-extrabold text-gray-900">Rincian Pengiriman & Item</h2>
            <div class="text-xs text-gray-600 space-y-1 bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                <div><span class="font-bold text-gray-800">Penerima:</span> <?= esc($order['recipient']) ?></div>
                <div><span class="font-bold text-gray-800">Alamat:</span> <?= esc($order['address']) ?></div>
                <?php if (! empty($order['file_grafir']) || ! empty($order['catatan_grafir'])): ?>
                    <div class="pt-1 border-t border-gray-200 mt-1">
                        <span class="font-bold text-brand-gold">Desain Grafir:</span>
                        <?php if (! empty($order['catatan_grafir'])): ?>
                            <span><?= esc($order['catatan_grafir']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($order['file_grafir'])): ?>
                            <a href="<?= base_url($order['file_grafir']) ?>" target="_blank" class="ml-2 font-bold text-brand-gold underline">Lihat File</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="divide-y divide-gray-100 text-xs">
                <?php foreach (($order['items'] ?? []) as $item): ?>
                    <div class="py-3 flex justify-between gap-4">
                        <div>
                            <div class="font-bold text-gray-900"><?= esc($item['name']) ?></div>
                            <div class="text-[11px] text-gray-500"><?= (int) $item['qty'] ?> × <?= esc(KitchenCatalog::formatRupiah($item['price'])) ?></div>
                            <?php if (! empty($item['engraving'])): ?>
                                <div class="text-[11px] text-brand-gold font-semibold">Grafir: <?= esc($item['engraving']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="font-bold text-gray-900 shrink-0">
                            <?= esc(KitchenCatalog::formatRupiah($item['price'] * $item['qty'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="border-t border-gray-100 pt-3 flex justify-between items-center text-sm font-extrabold">
                <span class="text-gray-900">Total Pembayaran</span>
                <span class="text-brand-gold"><?= esc(KitchenCatalog::formatRupiah($order['total'])) ?></span>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
