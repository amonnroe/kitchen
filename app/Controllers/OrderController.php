<?php

namespace App\Controllers;

use App\Libraries\KitchenCatalog;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;

class OrderController extends BaseController
{
    public function checkout(): string|RedirectResponse
    {
        if (! $this->session->get('user')) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu untuk melanjutkan checkout.');
        }

        $cart = $this->session->get('cart') ?? [];
        if ($cart === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang belanja masih kosong.');
        }

        $items = [];
        $subtotal = 0;

        foreach ($cart as $entry) {
            $product = KitchenCatalog::findProduct((string) ($entry['sku'] ?? ''));
            if ($product === null) {
                continue;
            }
            $qty = max(1, (int) ($entry['qty'] ?? 1));
            $unitPrice = KitchenCatalog::unitPrice($product, $qty);
            $lineTotal = $unitPrice * $qty;
            $subtotal += $lineTotal;
            $items[] = [
                'id' => $product['id'],
                'sku' => $product['sku'],
                'name' => $product['name'],
                'qty' => $qty,
                'price' => $unitPrice,
                'line_total' => $lineTotal,
                'engraving' => (string) ($entry['engraving'] ?? ''),
            ];
        }

        $shippingFee = 150000;
        $tax = (int) round($subtotal * 0.11);
        $user = $this->session->get('user');

        return $this->render('pages/checkout', [
            'title' => 'Checkout - KIT/CHEN',
            'active_menu' => 'keranjang',
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shippingFee' => $shippingFee,
            'grandTotal' => $subtotal + $tax + $shippingFee,
            'shippingInfo' => $this->session->get('shipping_info') ?? [
                'nama_penerima' => $user['name'] ?? 'Pelanggan KIT/CHEN',
                'no_hp' => $user['phone'] ?? '-',
                'alamat' => $user['address'] ?? '-',
            ],
        ]);
    }

    public function processPayment(): RedirectResponse
    {
        $user = $this->session->get('user');
        if (! $user) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $cart = $this->session->get('cart') ?? [];
        if ($cart === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang kosong.');
        }

        $items = [];
        $subtotal = 0;

        foreach ($cart as $entry) {
            $product = KitchenCatalog::findProduct((string) ($entry['sku'] ?? ''));
            if ($product === null) {
                continue;
            }
            $qty = max(1, (int) ($entry['qty'] ?? 1));
            $unitPrice = KitchenCatalog::unitPrice($product, $qty);
            $subtotal += $unitPrice * $qty;
            $items[] = [
                'product_id' => $product['id'],
                'stock' => $product['stock'],
                'qty' => $qty,
                'price' => $unitPrice,
                'engraving' => (string) ($entry['engraving'] ?? ''),
            ];
        }

        $shippingInfo = $this->session->get('shipping_info') ?? [
            'nama_penerima' => $user['name'] ?? 'Pelanggan KIT/CHEN',
            'no_hp' => $user['phone'] ?? '-',
            'alamat' => $user['address'] ?? '-',
        ];

        $paymentLabels = [
            'va' => 'Transfer Bank Virtual Account',
            'qris' => 'QRIS',
            'cod' => 'Bayar di Tempat / Termin',
        ];
        $method = (string) ($this->request->getPost('payment_method') ?? 'va');

        $orderCode = 'PO-' . date('Y') . '-' . random_int(1000, 9999);
        $tax = (int) round($subtotal * 0.11);
        $shippingFee = 150000;
        $grandTotal = $subtotal + $tax + $shippingFee;

        $engravingFilePath = null;
        $engravingFile = $this->request->getFile('file_grafir');
        if ($engravingFile && $engravingFile->isValid() && ! $engravingFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'engravings';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newName = $engravingFile->getRandomName();
            $engravingFile->move($uploadDir, $newName);
            $engravingFilePath = 'uploads/engravings/' . $newName;
        }
        $engravingNote = trim((string) $this->request->getPost('catatan_grafir_order'));

        $orderModel = new OrderModel();
        $orderId = $orderModel->insert([
            'nomor_pesanan' => $orderCode,
            'user_id' => (int) $user['id'],
            'nama_penerima' => $shippingInfo['nama_penerima'] ?? $user['name'],
            'no_hp_penerima' => $shippingInfo['no_hp'] ?? $user['phone'],
            'alamat_penerima' => $shippingInfo['alamat'] ?? $user['address'],
            'total_harga' => $grandTotal,
            'metode_pembayaran' => $paymentLabels[$method] ?? 'Transfer Bank Virtual Account',
            'file_grafir' => $engravingFilePath,
            'catatan_grafir' => $engravingNote !== '' ? $engravingNote : null,
            'status_pembayaran' => 'Menunggu Validasi',
            'status_pesanan' => 'Menunggu Pembayaran',
            'garansi_berakhir' => date('Y-m-d', strtotime('+1 year')),
        ]);

        $itemModel = new OrderItemModel();
        $productModel = new ProductModel();

        foreach ($items as $item) {
            $itemModel->insert([
                'pesanan_id' => (int) $orderId,
                'produk_id' => (int) $item['product_id'],
                'qty' => (int) $item['qty'],
                'harga_satuan' => (float) $item['price'],
                'catatan_grafir' => $item['engraving'] !== '' ? $item['engraving'] : null,
            ]);

            $newStock = max(0, (int) $item['stock'] - (int) $item['qty']);
            $productModel->update((int) $item['product_id'], ['stok' => $newStock]);
        }

        $this->session->set('cart', []);

        return redirect()->to('/konfirmasi-pembayaran/' . $orderCode);
    }

    public function confirmation(string $orderCode = ''): string|RedirectResponse
    {
        $user = $this->session->get('user');
        if (! $user) {
            return redirect()->to('/login');
        }

        $orderModel = new OrderModel();
        $query = $orderModel;
        if (($user['role'] ?? '') !== 'admin') {
            $query = $query->where('user_id', (int) $user['id']);
        }
        if ($orderCode !== '') {
            $query->where('nomor_pesanan', $orderCode);
        } else {
            $query->orderBy('id', 'DESC');
        }
        $row = $query->first();

        $order = $row ? $this->hydrateOrder($row) : null;

        return $this->render('pages/konfirmasi_pembayaran', [
            'title' => 'Konfirmasi Pembayaran - KIT/CHEN',
            'active_menu' => 'pesanan',
            'order' => $order,
        ]);
    }

    public function history(): string|RedirectResponse
    {
        $user = $this->session->get('user');
        if (! $user) {
            return redirect()->to('/login')->with('error', 'Silakan masuk untuk melihat riwayat pesanan.');
        }

        $statusFilter = trim((string) ($this->request->getGet('status') ?? ''));
        $search = trim((string) ($this->request->getGet('cari') ?? ''));

        $orderModel = new OrderModel();
        $builder = $orderModel->where('user_id', (int) $user['id']);

        if ($statusFilter !== '') {
            $builder->where('status_pesanan', $statusFilter);
        }
        if ($search !== '') {
            $builder->like('nomor_pesanan', $search);
        }

        $rows = $builder->orderBy('id', 'DESC')->findAll();
        $orders = array_map([$this, 'hydrateOrder'], $rows);
        $allCount = (new OrderModel())->where('user_id', (int) $user['id'])->countAllResults();

        return $this->render('pages/riwayat_pesanan', [
            'title' => 'Riwayat Pesanan - KIT/CHEN',
            'active_menu' => 'pesanan',
            'orders' => $orders,
            'allOrdersCount' => $allCount,
            'statusFilter' => $statusFilter,
            'searchOrder' => $search,
        ]);
    }

    protected function hydrateOrder(array $row): array
    {
        $items = (new OrderItemModel())
            ->select('detail_pesanan.*, produk.nama_produk, produk.kode_sku')
            ->join('produk', 'produk.id = detail_pesanan.produk_id', 'left')
            ->where('pesanan_id', (int) $row['id'])
            ->findAll();

        $mappedItems = array_map(static fn(array $it): array => [
            'sku' => (string) ($it['kode_sku'] ?? '-'),
            'name' => (string) ($it['nama_produk'] ?? 'Produk'),
            'qty' => (int) $it['qty'],
            'price' => (float) $it['harga_satuan'],
            'engraving' => (string) ($it['catatan_grafir'] ?? ''),
        ], $items);

        return [
            'id' => (string) $row['nomor_pesanan'],
            'db_id' => (int) $row['id'],
            'date' => date('d M Y, H:i', strtotime((string) $row['created_at'])) . ' WIB',
            'status' => (string) $row['status_pesanan'],
            'payment_status' => (string) ($row['status_pembayaran'] ?? 'Menunggu Validasi'),
            'payment_method' => (string) ($row['metode_pembayaran'] ?? 'Transfer Bank Virtual Account'),
            'catatan_admin' => (string) ($row['catatan_admin'] ?? ''),
            'file_grafir' => (string) ($row['file_grafir'] ?? ''),
            'catatan_grafir' => (string) ($row['catatan_grafir'] ?? ''),
            'recipient' => (string) ($row['nama_penerima'] ?? '-'),
            'address' => (string) ($row['alamat_penerima'] ?? '-'),
            'total' => (float) $row['total_harga'],
            'items' => $mappedItems,
        ];
    }
}
