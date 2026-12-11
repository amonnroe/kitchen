<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">
    <?= $this->include('partials/alerts') ?>

    <!-- Header & Search Ticket -->
    <section class="bg-white rounded-2xl border border-gray-200 p-8 text-center space-y-4">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Layanan Purna Jual & Garansi</h1>
        <p class="text-xs sm:text-sm text-gray-500 max-w-xl mx-auto">
            Ajukan klaim garansi, jadwalkan servis berkala, atau pantau status tiket perbaikan peralatan Anda.
        </p>

        <form action="<?= base_url('purna-jual') ?>" method="get" class="max-w-lg mx-auto">
            <div class="flex items-center bg-gray-50 border border-gray-300 focus-within:border-brand-gold rounded-xl p-1">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 ml-3 mr-2"></i>
                <input type="text" name="tiket" value="<?= esc($ticketQuery ?? '') ?>" placeholder="Cari nomor tiket atau nama produk..." class="w-full text-xs bg-transparent outline-none">
                <button type="submit" class="bg-brand-dark text-white text-xs font-bold px-4 py-2 rounded-lg cursor-pointer">Cari</button>
            </div>
        </form>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Pengajuan -->
        <form action="<?= base_url('purna-jual/ajukan') ?>" method="post" class="lg:col-span-5 bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <?= csrf_field() ?>
            <h2 class="text-base font-extrabold text-gray-900">Ajukan Layanan / Klaim Garansi</h2>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Produk</label>
                <select name="product" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-xs font-semibold outline-none">
                    <?php foreach (($products ?? []) as $p): ?>
                        <option value="<?= esc($p['name']) ?>"><?= esc($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Layanan</label>
                <select name="type" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-xs font-semibold outline-none">
                    <option value="Klaim Garansi Kerusakan Komponen">Klaim Garansi Kerusakan Komponen</option>
                    <option value="Jadwal Servis Berkala & Kalibrasi">Jadwal Servis Berkala & Kalibrasi</option>
                    <option value="Permintaan Suku Cadang">Permintaan Suku Cadang</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Kendala</label>
                <textarea name="notes" rows="3" placeholder="Jelaskan kendala atau kebutuhan servis..." class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-xs outline-none"></textarea>
            </div>

            <button type="submit" class="w-full bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold py-3 rounded-xl cursor-pointer transition">
                Kirim Permohonan
            </button>
        </form>

        <!-- Daftar Tiket -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h2 class="text-base font-extrabold text-gray-900">Daftar Tiket Layanan</h2>

            <?php if (empty($tickets)): ?>
                <p class="text-xs text-gray-500 py-6 text-center">Belum ada tiket layanan yang ditemukan.</p>
            <?php else: ?>
                <div class="divide-y divide-gray-100 space-y-3">
                    <?php foreach ($tickets as $t): ?>
                        <div class="pt-3 first:pt-0 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold text-gray-900">#<?= esc($t['id']) ?> — <?= esc($t['type']) ?></span>
                                <span class="bg-brand-goldLight text-brand-gold text-[10px] font-bold px-2.5 py-0.5 rounded-full"><?= esc($t['status']) ?></span>
                            </div>
                            <div class="text-xs font-semibold text-gray-700"><?= esc($t['product']) ?></div>
                            <p class="text-[11px] text-gray-500"><?= esc($t['notes']) ?> • <?= esc($t['date']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
