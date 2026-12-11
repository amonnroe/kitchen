<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Panel Admin - KIT/CHEN') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: {
                            gold: '#9A5B13',
                            goldLight: '#FEF6EC',
                            dark: '#0A0A0A'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F3F4F6; color: #111827; }
    </style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row antialiased">

    <!-- Sidebar -->
    <aside class="w-full lg:w-64 bg-brand-dark text-white flex flex-col shrink-0">
        <div class="p-5 border-b border-white/10 flex items-center justify-between">
            <a href="<?= base_url('admin') ?>" class="flex flex-col leading-none">
                <span class="text-lg font-extrabold tracking-tight">KIT<span class="text-amber-500">/</span>CHEN</span>
                <span class="text-[10px] font-bold tracking-wider text-amber-400 uppercase mt-0.5">PANEL ADMIN</span>
            </a>
            <a href="<?= base_url('/') ?>" class="lg:hidden text-xs font-bold bg-amber-600 px-3 py-1.5 rounded-lg">Ke Toko</a>
        </div>

        <nav class="p-4 space-y-1 flex-1 text-xs font-semibold">
            <?php
            $menus = [
                ['key' => 'dashboard', 'url' => 'admin', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                ['key' => 'pesanan', 'url' => 'admin/pesanan', 'icon' => 'credit-card', 'label' => 'Validasi & Pesanan'],
                ['key' => 'produk', 'url' => 'admin/produk', 'icon' => 'package', 'label' => 'Kelola Produk (CRUD)'],
                ['key' => 'layanan', 'url' => 'admin/layanan', 'icon' => 'wrench', 'label' => 'Layanan Purna Jual'],
                ['key' => 'pengguna', 'url' => 'admin/pengguna', 'icon' => 'users', 'label' => 'Daftar Pengguna'],
            ];
            foreach ($menus as $m):
                $active = ($admin_menu ?? '') === $m['key'];
            ?>
                <a href="<?= base_url($m['url']) ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition <?= $active ? 'bg-amber-600 text-white font-bold' : 'text-gray-300 hover:bg-white/10 hover:text-white' ?>">
                    <i data-lucide="<?= $m['icon'] ?>" class="w-4 h-4"></i>
                    <span><?= esc($m['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <!-- Role Switcher to Storefront -->
        <div class="p-4 border-t border-white/10 space-y-2">
            <a href="<?= base_url('/') ?>" class="w-full bg-white text-gray-900 hover:bg-gray-100 text-xs font-extrabold py-2.5 px-3 rounded-xl flex items-center justify-center gap-2 transition">
                <i data-lucide="store" class="w-4 h-4 text-brand-gold"></i>
                <span>Beralih ke Toko (Pembeli)</span>
            </a>
            <a href="<?= base_url('logout') ?>" class="w-full text-red-400 hover:bg-white/5 text-xs font-semibold py-2 px-3 rounded-xl flex items-center justify-center gap-2 transition">
                <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between gap-4">
            <h1 class="text-base sm:text-lg font-extrabold text-gray-900 truncate"><?= esc($title ?? 'Panel Admin') ?></h1>
            <div class="flex items-center gap-3 text-xs">
                <span class="hidden sm:inline text-gray-500">Masuk sebagai <strong class="text-gray-900"><?= esc($currentUser['username'] ?? 'admin') ?></strong></span>
                <a href="<?= base_url('keranjang') ?>" class="inline-flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold px-3 py-1.5 rounded-lg transition">
                    <i data-lucide="shopping-cart" class="w-3.5 h-3.5"></i>
                    <span>Keranjang (<?= (int) ($cartCount ?? 0) ?>)</span>
                </a>
            </div>
        </header>

        <main class="p-6 flex-1 space-y-6">
            <?= $this->include('partials/alerts') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
