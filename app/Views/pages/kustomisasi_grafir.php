<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Kustomisasi Grafir Logo</h1>
        <p class="text-xs sm:text-sm text-gray-500 mt-1">
            Tambahkan ukiran teks atau logo bisnis Anda pada mesin espresso, meja stainless, atau pisau chef sebelum ditambahkan ke keranjang.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Preview Canvas -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-200 p-5 space-y-4">
            <div class="relative rounded-xl overflow-hidden bg-gray-900 aspect-[16/10] flex items-center justify-center">
                <img id="previewImg" src="<?= esc($engraveProducts[0]['img'] ?? '') ?>" alt="Preview Produk" class="w-full h-full object-cover opacity-80">
                <div id="engravingOverlay" class="absolute border-2 border-dashed border-amber-400 bg-black/50 px-5 py-2.5 rounded-lg text-center transition-all duration-150">
                    <div id="overlayText" class="text-amber-300 font-extrabold tracking-widest uppercase text-sm">NAMA KAFE ANDA</div>
                </div>
            </div>
            <p class="text-[11px] text-gray-500 text-center">Simulasi tampilan posisi grafir pada permukaan produk.</p>
        </div>

        <!-- Form Controls -->
        <form action="<?= base_url('keranjang/tambah') ?>" method="post" class="lg:col-span-5 bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1.5">Pilih Produk Siap Grafir</label>
                <select name="sku" id="skuSelect" onchange="updateProductPreview()" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none">
                    <?php foreach (($engraveProducts ?? []) as $ep): ?>
                        <option value="<?= esc($ep['sku']) ?>" data-img="<?= esc($ep['img']) ?>">
                            <?= esc($ep['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1.5">Teks / Nama Logo Grafir</label>
                <input type="text" name="engraving" id="engravingInput" value="NAMA KAFE ANDA" maxlength="40" required oninput="updateOverlay()" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:border-brand-gold">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1.5">Ukuran</label>
                    <input type="range" id="scaleRange" min="0.7" max="1.5" step="0.1" value="1" oninput="updateOverlay()" class="w-full accent-amber-700">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-800 mb-1.5">Rotasi</label>
                    <input type="range" id="rotateRange" min="-15" max="15" step="1" value="0" oninput="updateOverlay()" class="w-full accent-amber-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-800 mb-1.5">Jumlah Unit</label>
                <input type="number" name="qty" value="1" min="1" class="w-24 bg-gray-50 border border-gray-200 rounded-xl px-3.5 py-2 text-xs font-bold outline-none">
            </div>

            <button type="submit" class="w-full bg-brand-dark hover:bg-gray-800 text-white text-xs font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 transition cursor-pointer">
                <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                <span>Tambahkan ke Keranjang dengan Grafir</span>
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function updateProductPreview() {
    const sel = document.getElementById('skuSelect');
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.img) {
        document.getElementById('previewImg').src = opt.dataset.img;
    }
}
function updateOverlay() {
    const text = document.getElementById('engravingInput').value || 'NAMA KAFE ANDA';
    const scale = document.getElementById('scaleRange').value;
    const rotate = document.getElementById('rotateRange').value;
    document.getElementById('overlayText').textContent = text;
    document.getElementById('engravingOverlay').style.transform = `scale(${scale}) rotate(${rotate}deg)`;
}
</script>
<?= $this->endSection() ?>
