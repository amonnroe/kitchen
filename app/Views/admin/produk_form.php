<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$isEdit = ! empty($product);
?>
<div class="max-w-3xl bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
    <div class="flex items-center justify-between border-b border-gray-100 pb-4">
        <h2 class="text-base font-extrabold text-gray-900"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h2>
        <a href="<?= base_url('admin/produk') ?>" class="text-xs font-bold text-gray-500 hover:text-gray-900">&larr; Kembali</a>
    </div>

    <form action="<?= base_url('admin/produk/simpan') ?>" method="post" enctype="multipart/form-data" class="space-y-4">
        <?= csrf_field() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
        <?php endif; ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Kode SKU</label>
                <input type="text" name="kode_sku" required value="<?= esc($product['kode_sku'] ?? old('kode_sku')) ?>" placeholder="Contoh: ESP-PRO-2G" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Kategori</label>
                <select name="kategori" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
                    <?php foreach (($categories ?? []) as $cat): ?>
                        <option value="<?= esc($cat['slug']) ?>" <?= ($product['kategori'] ?? '') === $cat['slug'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Produk</label>
            <input type="text" name="nama_produk" required value="<?= esc($product['nama_produk'] ?? old('nama_produk')) ?>" placeholder="Nama lengkap peralatan dapur" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none"><?= esc($product['deskripsi'] ?? old('deskripsi')) ?></textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Harga Satuan (Rp)</label>
                <input type="number" name="harga" required min="1" value="<?= esc((string) ((int) ($product['harga'] ?? old('harga') ?? 0))) ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Harga Grosir (Rp)</label>
                <input type="number" name="harga_grosir" min="0" value="<?= esc((string) ((int) ($product['harga_grosir'] ?? old('harga_grosir') ?? 0))) ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Min. Unit Grosir</label>
                <input type="number" name="min_grosir" min="1" value="<?= esc((string) ($product['min_grosir'] ?? old('min_grosir') ?? 2)) ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Stok</label>
                <input type="number" name="stok" min="0" required value="<?= esc((string) ($product['stok'] ?? old('stok') ?? 10)) ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Badge Label</label>
                <input type="text" name="badge" value="<?= esc($product['badge'] ?? old('badge') ?? 'READY STOCK') ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Garansi</label>
                <input type="text" name="garansi" value="<?= esc($product['garansi'] ?? old('garansi') ?? '1 Tahun Garansi Resmi') ?>" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Unggah Gambar dari Folder (Opsional)</label>
                <input type="file" name="gambar_file" accept="image/*" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2 text-xs outline-none file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-brand-dark file:text-white cursor-pointer">
                <p class="text-[11px] text-gray-400 mt-1">Jika diunggah, gambar lokal akan diprioritaskan.</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Atau URL Gambar Produk</label>
                <input type="text" name="gambar" value="<?= esc($product['gambar'] ?? old('gambar')) ?>" placeholder="https://... atau uploads/products/..." class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none">
            </div>
        </div>
        <?php if (! empty($product['gambar'])): ?>
            <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-xl border border-gray-200">
                <img src="<?= esc(\App\Libraries\KitchenCatalog::imageUrl((string) $product['gambar'])) ?>" alt="Preview" class="w-14 h-14 rounded-lg object-cover bg-white border border-gray-200">
                <div class="text-[11px] text-gray-600 break-all">
                    <div class="font-bold text-gray-800">Gambar Saat Ini:</div>
                    <?= esc($product['gambar']) ?>
                </div>
            </div>
        <?php endif; ?>

        <label class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
            <input type="checkbox" name="siap_grafir" value="1" <?= ! empty($product['siap_grafir']) ? 'checked' : '' ?> class="rounded accent-amber-700">
            <span>Mendukung Kustomisasi Grafir Logo</span>
        </label>

        <div class="pt-2">
            <button type="submit" class="bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold px-6 py-3 rounded-xl cursor-pointer transition">
                <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' ?>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
