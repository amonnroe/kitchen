<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'KIT/CHEN - Peralatan Dapur Komersial') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            gold: '#9A5B13',
                            goldLight: '#FEF6EC',
                            goldBorder: '#F5DEC0',
                            dark: '#0A0A0A',
                            surface: '#F6F6F6',
                            muted: '#6B7280'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9FAFB; color: #111827; }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased">

    <!-- Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 py-3 flex items-center justify-between gap-4">
            <!-- Brand Logo -->
            <a href="<?= base_url('/') ?>" class="flex flex-col leading-none shrink-0">
                <span class="text-xl font-extrabold tracking-tight text-gray-900">KIT<span class="text-brand-gold">/</span>CHEN</span>
                <span class="text-[10px] font-bold tracking-wider text-brand-gold uppercase mt-0.5">ALAT DAPUR PILIHAN</span>
            </a>

            <!-- Search Bar -->
            <form action="<?= base_url('katalog') ?>" method="get" class="hidden md:flex flex-1 max-w-2xl items-center bg-gray-100 rounded-xl p-1 border border-gray-200 focus-within:border-gray-400 focus-within:bg-white transition">
                <select name="kategori" class="bg-transparent text-xs font-semibold text-gray-700 px-3 py-2 outline-none border-r border-gray-300 cursor-pointer">
                    <option value="">Semua Kategori</option>
                    <?php foreach (($categories ?? []) as $cat): ?>
                        <option value="<?= esc($cat['slug']) ?>" <?= ($selectedCategory ?? '') === $cat['slug'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="flex items-center flex-1 px-3">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 mr-2"></i>
                    <input type="text" name="q" value="<?= esc($searchQuery ?? '') ?>" placeholder="Cari peralatan dapur, SKU, atau kategori..." class="w-full bg-transparent text-sm text-gray-800 placeholder-gray-400 outline-none">
                </div>
                <button type="submit" class="bg-brand-dark hover:bg-gray-800 text-white text-xs font-semibold px-4 py-2.5 rounded-lg flex items-center gap-1.5 transition cursor-pointer">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    <span>Cari</span>
                </button>
            </form>

            <!-- Action Icons & User -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                    <a href="<?= base_url('admin') ?>" class="inline-flex items-center gap-1.5 bg-brand-gold hover:bg-amber-800 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg transition">
                        <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Panel Admin</span>
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('pesanan') ?>" class="p-2 text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition" title="Riwayat Pesanan">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </a>
                <a href="<?= base_url('keranjang') ?>" class="relative p-2 text-gray-600 hover:text-gray-900 rounded-lg hover:bg-gray-100 transition" title="Keranjang Belanja">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    <span id="cartCountBadge" class="<?= ($cartCount ?? 0) > 0 ? '' : 'hidden' ?> absolute -top-0.5 -right-0.5 bg-brand-gold text-white text-[10px] font-bold min-w-[16px] h-4 px-1 rounded-full flex items-center justify-center">
                        <?= (int) ($cartCount ?? 0) ?>
                    </span>
                </a>
                <div class="h-6 w-px bg-gray-200"></div>
                <?php if (! empty($currentUser)): ?>
                    <a href="<?= base_url('profil') ?>" class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-full hover:bg-gray-100 transition">
                        <div class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center bg-gray-50 text-gray-700">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xs font-bold text-gray-800 hidden sm:inline"><?= esc($currentUser['name']) ?></span>
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="text-xs font-bold text-gray-700 hover:text-brand-gold px-2.5 py-2 rounded-lg hover:bg-gray-100 transition">
                        Masuk
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Secondary Navigation -->
        <nav class="border-t border-gray-100 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-11 flex items-center gap-6 sm:gap-8 text-xs font-semibold text-gray-600 overflow-x-auto">
                <?php
                $navItems = [
                    ['key' => 'beranda', 'url' => '/', 'label' => 'Beranda'],
                    ['key' => 'katalog', 'url' => 'katalog', 'label' => 'Katalog Produk'],
                    ['key' => 'grafir', 'url' => 'kustomisasi-grafir', 'label' => 'Kustomisasi Grafir'],
                    ['key' => 'purna-jual', 'url' => 'purna-jual', 'label' => 'Layanan Purna Jual'],
                ];
                foreach ($navItems as $item):
                    $isActive = ($active_menu ?? '') === $item['key'];
                ?>
                    <a href="<?= base_url($item['url']) ?>" class="hover:text-brand-gold transition whitespace-nowrap <?= $isActive ? 'text-brand-gold font-bold' : '' ?>">
                        <?= esc($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
            <div>
                <span class="font-bold text-gray-900">KIT/CHEN</span> &mdash; E-Commerce Peralatan Dapur Komersial &copy; <?= date('Y') ?>.
            </div>
            <div class="flex items-center gap-6">
                <a href="<?= base_url('katalog') ?>" class="hover:text-gray-900">Katalog</a>
                <a href="<?= base_url('kustomisasi-grafir') ?>" class="hover:text-gray-900">Kustomisasi Grafir</a>
                <a href="<?= base_url('purna-jual') ?>" class="hover:text-gray-900">Garansi & Servis</a>
            </div>
        </div>
    </footer>

    <div id="cartToast" class="fixed bottom-5 right-5 z-50 hidden bg-brand-dark text-white text-xs font-semibold px-4 py-3 rounded-xl shadow-lg flex items-center gap-2.5">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 shrink-0"></i>
        <span id="cartToastMsg">Ditambahkan ke keranjang</span>
    </div>

    <script>
        lucide.createIcons();

        async function addToCart(sku, qty = 1, engraving = '') {
            const body = new URLSearchParams();
            body.append('sku', sku);
            body.append('qty', qty);
            if (engraving) body.append('engraving', engraving);
            body.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            try {
                const res = await fetch('<?= base_url('keranjang/tambah') ?>', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: body.toString()
                });
                const data = await res.json();
                if (data.success) {
                    const badge = document.getElementById('cartCountBadge');
                    if (badge) {
                        badge.textContent = data.cartCount;
                        badge.classList.remove('hidden');
                    }
                    const toast = document.getElementById('cartToast');
                    const msg = document.getElementById('cartToastMsg');
                    if (toast && msg) {
                        msg.textContent = data.message || 'Produk ditambahkan ke keranjang';
                        toast.classList.remove('hidden');
                        setTimeout(() => toast.classList.add('hidden'), 2600);
                    }
                }
            } catch (e) {
                window.location.href = '<?= base_url('keranjang/tambah') ?>/' + encodeURIComponent(sku);
            }
        }
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
