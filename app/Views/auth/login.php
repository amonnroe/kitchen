<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="w-full max-w-[440px] bg-white rounded-2xl border border-gray-200/80 shadow-sm p-8 sm:p-10">
    <div class="text-center mb-7">
        <a href="<?= base_url('/') ?>" class="inline-block text-sm font-extrabold tracking-tight text-gray-900 mb-1">
            KIT<span class="text-brand-gold">/</span>CHEN
        </a>
        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Masuk ke Akun Anda</h1>
        <p class="text-xs sm:text-sm text-gray-500 mt-1.5">Masuk untuk mengelola keranjang dan pesanan peralatan dapur</p>
    </div>

    <?= $this->include('partials/alerts') ?>

    <form action="<?= base_url('auth/login') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <div>
            <label class="block text-xs font-bold text-gray-800 mb-1.5">Username, Email, atau Nomor Ponsel</label>
            <div class="relative flex items-center">
                <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5"></i>
                <input type="text" name="identity" value="<?= old('identity') ?>" required placeholder="admin atau nama@email.com"
                    class="w-full bg-gray-100/80 border border-gray-200/80 focus:border-gray-400 focus:bg-white rounded-xl pl-10 pr-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-800 mb-1.5">Kata Sandi</label>
            <div class="relative flex items-center">
                <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5"></i>
                <input type="password" id="login_password" name="password" required placeholder="Masukkan kata sandi"
                    class="w-full bg-gray-100/80 border border-gray-200/80 focus:border-gray-400 focus:bg-white rounded-xl pl-10 pr-10 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition">
                <button type="button" onclick="togglePassword('login_password', this)" class="absolute right-3.5 text-gray-400 hover:text-gray-700">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="w-full bg-brand-dark hover:bg-gray-800 text-white font-semibold text-sm py-3.5 rounded-xl flex items-center justify-center gap-2 transition cursor-pointer mt-2">
            <span>Masuk</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
    </form>

    <div class="border-t border-gray-100 mt-6 pt-5 text-center text-xs text-gray-600">
        Belum punya akun? <a href="<?= base_url('register') ?>" class="font-bold text-brand-gold hover:underline">Daftar Sekarang &rsaquo;</a>
    </div>
</div>
<?= $this->endSection() ?>
