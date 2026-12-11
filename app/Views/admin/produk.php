<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
use App\Libraries\KitchenCatalog;
?>
<div class="flex items-center justify-between">
    <p class="text-xs text-gray-500">Total <?= count($products ?? []) ?> produk terdaftar di database</p>
    <a href="<?= base_url('admin/produk/tambah') ?>" class="bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl inline-flex items-center gap-1.5 transition">
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Tambah Produk</span>
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-[11px] text-gray-500 uppercase border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3">Produk</th>
                    <th class="px-4 py-3">SKU</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga Satuan</th>
                    <th class="px-4 py-3">Grosir</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach (($products ?? []) as $p): ?>
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="<?= esc(KitchenCatalog::imageUrl((string) ($p['gambar'] ?? ''))) ?>" class="w-10 h-10 rounded-lg object-cover bg-gray-100 shrink-0">
                                <div class="font-bold text-gray-900 max-w-xs truncate"><?= esc($p['nama_produk']) ?></div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 font-mono text-[11px] text-gray-600"><?= esc($p['kode_sku']) ?></td>
                        <td class="px-4 py-3.5 text-gray-600"><?= esc(KitchenCatalog::categoryName((string) $p['kategori'])) ?></td>
                        <td class="px-4 py-3.5 font-bold text-gray-900"><?= esc(KitchenCatalog::formatRupiah($p['harga'])) ?></td>
                        <td class="px-4 py-3.5 text-brand-gold font-bold"><?= esc(KitchenCatalog::formatRupiah($p['harga_grosir'] ?: $p['harga'])) ?></td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded-md font-bold <?= (int) $p['stok'] <= 3 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-800' ?>">
                                <?= (int) $p['stok'] ?>
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="<?= base_url('admin/produk/edit/' . $p['id']) ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold px-3 py-1.5 rounded-lg">Edit</a>
                                <form action="<?= base_url('admin/produk/hapus/' . $p['id']) ?>" method="post" onsubmit="return confirm('Hapus produk ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 font-bold px-3 py-1.5 rounded-lg cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
