<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <?= $this->include('partials/alerts') ?>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
        <!-- Sidebar Ringkas -->
        <aside class="md:col-span-4 bg-white rounded-2xl border border-gray-200 p-6 text-center space-y-3">
            <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 flex items-center justify-center text-gray-800">
                <i data-lucide="user" class="w-8 h-8"></i>
            </div>
            <div>
                <h1 class="text-lg font-extrabold text-gray-900"><?= esc($user['name'] ?? 'Pelanggan') ?></h1>
                <p class="text-xs text-gray-500"><?= esc($user['email'] ?? '-') ?></p>
                <p class="text-xs font-semibold text-brand-gold mt-1"><?= esc($user['business'] ?? '-') ?></p>
            </div>
            <div class="border-t border-gray-100 pt-3 flex justify-between text-xs">
                <span class="text-gray-500">Total Pesanan</span>
                <a href="<?= base_url('pesanan') ?>" class="font-extrabold text-brand-gold hover:underline"><?= (int) ($orderCount ?? 0) ?> Pesanan</a>
            </div>
            <?php if (! empty($currentUser)): ?>
                <a href="<?= base_url('logout') ?>" class="block w-full bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold py-2.5 rounded-xl transition">
                    Keluar
                </a>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="block w-full bg-brand-dark text-white text-xs font-bold py-2.5 rounded-xl transition">
                    Masuk Akun
                </a>
            <?php endif; ?>
        </aside>

        <!-- Form Edit Profil -->
        <form action="<?= base_url('profil/update') ?>" method="post" class="md:col-span-8 bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <?= csrf_field() ?>
            <h2 class="text-base font-extrabold text-gray-900">Informasi Akun & Alamat</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="<?= esc($user['name'] ?? '') ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Usaha / Kafe</label>
                    <input type="text" name="business" value="<?= esc($user['business'] ?? '') ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="<?= esc($user['email'] ?? '') ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="<?= esc($user['phone'] ?? '') ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Pengiriman Utama</label>
                <textarea name="address" rows="2" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none"><?= esc($user['address'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold px-5 py-3 rounded-xl cursor-pointer transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
