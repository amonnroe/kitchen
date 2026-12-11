<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
    <h2 class="text-sm font-extrabold text-gray-900">Tiket Layanan Purna Jual & Garansi</h2>

    <?php if (empty($tickets)): ?>
        <p class="text-xs text-gray-500 py-6 text-center">Belum ada tiket layanan masuk.</p>
    <?php else: ?>
        <div class="divide-y divide-gray-100 space-y-4">
            <?php foreach ($tickets as $t): ?>
                <div class="pt-4 first:pt-0 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="text-xs font-extrabold text-gray-900">#<?= esc($t['nomor_tiket']) ?> — <?= esc($t['jenis_kendala']) ?></span>
                            <div class="text-xs text-gray-600 mt-0.5">
                                Pelanggan: <strong><?= esc($t['nama_lengkap'] ?? '-') ?></strong> • Produk: <?= esc($t['nama_produk'] ?? '-') ?>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-0.5"><?= esc($t['deskripsi_kendala']) ?></p>
                        </div>
                        <span class="bg-brand-goldLight text-brand-gold text-[10px] font-bold px-2.5 py-1 rounded-full w-fit">
                            <?= esc($t['status_tiket']) ?>
                        </span>
                    </div>

                    <form action="<?= base_url('admin/layanan/update/' . $t['id']) ?>" method="post" class="flex flex-wrap items-center gap-2">
                        <?= csrf_field() ?>
                        <select name="status_tiket" class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none">
                            <?php foreach (['Menunggu Konfirmasi', 'Diproses', 'Selesai'] as $st): ?>
                                <option value="<?= esc($st) ?>" <?= $t['status_tiket'] === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" name="catatan_teknisi" value="<?= esc($t['catatan_teknisi'] ?? '') ?>" placeholder="Catatan teknisi..." class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-xs outline-none flex-1 min-w-[200px]">
                        <button type="submit" class="bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold px-4 py-2 rounded-xl cursor-pointer transition">
                            Simpan
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
