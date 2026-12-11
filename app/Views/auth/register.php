<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="w-full max-w-[440px] bg-white rounded-2xl border border-gray-200/80 shadow-sm p-8 sm:p-10">
    <div class="text-center mb-7">
        <a href="<?= base_url('/') ?>" class="inline-block text-sm font-extrabold tracking-tight text-gray-900 mb-1">
            KIT<span class="text-brand-gold">/</span>CHEN
        </a>
        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Daftar Akun Baru</h1>
        <p class="text-xs sm:text-sm text-gray-500 mt-1.5">Buat akun untuk mulai berbelanja dan melacak pesanan Anda</p>
    </div>

    <?= $this->include('partials/alerts') ?>

    <form action="<?= base_url('auth/register') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <div>
            <label class="block text-xs font-bold text-gray-800 mb-1.5">Nama Lengkap</label>
            <div class="relative flex items-center">
                <i data-lucide="user" class="w-4 h-4 text-gray-400 absolute left-3.5"></i>
                <input type="text" name="nama_lengkap" value="<?= old('nama_lengkap') ?>" required placeholder="Nama lengkap Anda"
                    class="w-full bg-gray-100/80 border border-gray-200/80 focus:border-gray-400 focus:bg-white rounded-xl pl-10 pr-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-800 mb-1.5">Email atau Nomor Ponsel</label>
            <div class="relative flex items-center">
                <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5"></i>
                <input type="text" name="kontak" value="<?= old('kontak') ?>" required placeholder="nama@email.com atau 0812xxxx"
                    class="w-full bg-gray-100/80 border border-gray-200/80 focus:border-gray-400 focus:bg-white rounded-xl pl-10 pr-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-800 mb-1.5">Kata Sandi</label>
            <div class="relative flex items-center">
                <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5"></i>
                <input type="password" id="reg_password" name="password" minlength="8" required placeholder="Minimal 8 karakter"
                    class="w-full bg-gray-100/80 border border-gray-200/80 focus:border-gray-400 focus:bg-white rounded-xl pl-10 pr-10 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition">
                <button type="button" onclick="togglePassword('reg_password', this)" class="absolute right-3.5 text-gray-400 hover:text-gray-700">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-800 mb-1.5">Konfirmasi Kata Sandi</label>
            <div class="relative flex items-center">
                <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5"></i>
                <input type="password" id="reg_password_confirm" name="password_confirm" minlength="8" required placeholder="Ulangi kata sandi"
                    class="w-full bg-gray-100/80 border border-gray-200/80 focus:border-gray-400 focus:bg-white rounded-xl pl-10 pr-4 py-3 text-sm text-gray-900 placeholder-gray-400 outline-none transition">
            </div>
        </div>

        <button type="submit" class="w-full bg-brand-dark hover:bg-gray-800 text-white font-semibold text-sm py-3.5 rounded-xl flex items-center justify-center gap-2 transition cursor-pointer mt-2">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Daftar Akun</span>
        </button>
    </form>

    <p class="text-center text-xs text-gray-600 mt-6">
        Sudah punya akun? <a href="<?= base_url('login') ?>" class="font-bold text-brand-gold hover:underline">Masuk di sini</a>
    </p>
</div>
<?= $this->endSection() ?>
