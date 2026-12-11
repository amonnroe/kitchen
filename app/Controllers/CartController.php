<?php

namespace App\Controllers;

use App\Libraries\KitchenCatalog;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class CartController extends BaseController
{
    public function index(): string
    {
        [$items, $subtotal, $totalQty] = $this->buildCartDetails();

        return $this->render('pages/keranjang', [
            'title' => 'Keranjang Belanja - KIT/CHEN',
            'active_menu' => 'keranjang',
            'cartItems' => $items,
            'subtotal' => $subtotal,
            'totalQty' => $totalQty,
            'shippingFee' => $subtotal > 0 ? 150000 : 0,
            'shippingInfo' => $this->session->get('shipping_info') ?? [
                'nama_penerima' => $this->session->get('user')['name'] ?? 'Pelanggan KIT/CHEN',
                'no_hp' => $this->session->get('user')['phone'] ?? '081234567890',
                'alamat' => $this->session->get('user')['address'] ?? 'Jl. Sutomo No. 142, Medan',
            ],
        ]);
    }

    public function add(string $sku = ''): RedirectResponse|ResponseInterface
    {
        $sku = $sku !== '' ? $sku : (string) $this->request->getPost('sku');
        $product = KitchenCatalog::findProduct($sku);

        if ($product === null) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Produk tidak ditemukan.']);
            }
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $qty = max(1, (int) ($this->request->getPost('qty') ?? 1));
        $engraving = trim((string) ($this->request->getPost('engraving') ?? ''));
        $buyNow = (bool) ($this->request->getPost('buy_now') ?? $this->request->getGet('buy_now') ?? false);

        $cart = $this->session->get('cart') ?? [];
        $key = strtoupper($product['sku']);

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
            if ($engraving !== '') {
                $cart[$key]['engraving'] = $engraving;
            }
        } else {
            $cart[$key] = [
                'sku' => $key,
                'qty' => $qty,
                'engraving' => $engraving,
            ];
        }

        $this->session->set('cart', $cart);
        $cartCount = array_sum(array_map(static fn(array $item): int => (int) ($item['qty'] ?? 0), $cart));

        if ($buyNow) {
            return redirect()->to('/checkout');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'cartCount' => $cartCount,
                'message' => $product['name'] . ' ditambahkan ke keranjang.',
            ]);
        }

        return redirect()->back()->with('success', $product['name'] . ' berhasil ditambahkan ke keranjang.');
    }

    public function update(): RedirectResponse
    {
        $sku = strtoupper(trim((string) $this->request->getPost('sku')));
        $qty = (int) $this->request->getPost('qty');

        $cart = $this->session->get('cart') ?? [];
        if (isset($cart[$sku])) {
            if ($qty <= 0) {
                unset($cart[$sku]);
            } else {
                $cart[$sku]['qty'] = $qty;
            }
            $this->session->set('cart', $cart);
        }

        return redirect()->to('/keranjang');
    }

    public function remove(string $sku): RedirectResponse
    {
        $cart = $this->session->get('cart') ?? [];
        unset($cart[strtoupper(trim($sku))]);
        $this->session->set('cart', $cart);

        return redirect()->to('/keranjang')->with('success', 'Item dihapus dari keranjang.');
    }

    public function proceedToCheckout(): RedirectResponse
    {
        $this->session->set('shipping_info', [
            'nama_penerima' => trim((string) $this->request->getPost('nama_penerima')),
            'no_hp' => trim((string) $this->request->getPost('no_hp')),
            'alamat' => trim((string) $this->request->getPost('alamat')),
        ]);

        return redirect()->to('/checkout');
    }

    /**
     * @return array{0: array, 1: int, 2: int}
     */
    protected function buildCartDetails(): array
    {
        $cart = $this->session->get('cart') ?? [];
        $items = [];
        $subtotal = 0;
        $totalQty = 0;

        foreach ($cart as $entry) {
            $product = KitchenCatalog::findProduct((string) ($entry['sku'] ?? ''));
            if ($product === null) {
                continue;
            }

            $qty = max(1, (int) ($entry['qty'] ?? 1));
            $unitPrice = KitchenCatalog::unitPrice($product, $qty);
            $lineTotal = $unitPrice * $qty;

            $items[] = [
                'product' => $product,
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'is_wholesale' => $unitPrice < $product['price'],
                'engraving' => (string) ($entry['engraving'] ?? ''),
            ];

            $subtotal += $lineTotal;
            $totalQty += $qty;
        }

        return [$items, $subtotal, $totalQty];
    }
}
