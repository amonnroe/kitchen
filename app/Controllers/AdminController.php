<?php

namespace App\Controllers;

use App\Libraries\KitchenCatalog;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\ServiceTicketModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AdminController extends BaseController
{
    public function dashboard(): string
    {
        $orderModel = new OrderModel();
        $productModel = new ProductModel();
        $ticketModel = new ServiceTicketModel();

        $totalProducts = $productModel->countAllResults();
        $totalOrders = $orderModel->countAllResults();
        $pendingPayments = (new OrderModel())->where('status_pembayaran', 'Menunggu Validasi')->countAllResults();
        $activeTickets = (new ServiceTicketModel())->whereIn('status_tiket', ['Menunggu Konfirmasi', 'Diproses'])->countAllResults();

        $validatedRows = (new OrderModel())->where('status_pembayaran', 'Tervalidasi')->findAll();
        $revenue = array_sum(array_map(static fn(array $r): float => (float) $r['total_harga'], $validatedRows));

        $recentOrders = (new OrderModel())
            ->select('pesanan.*, users.nama_lengkap, users.username')
            ->join('users', 'users.id = pesanan.user_id', 'left')
            ->orderBy('pesanan.id', 'DESC')
            ->findAll(5);

        return $this->render('admin/dashboard', [
            'title' => 'Dashboard Admin - KIT/CHEN',
            'admin_menu' => 'dashboard',
            'stats' => [
                'totalProducts' => $totalProducts,
                'totalOrders' => $totalOrders,
                'pendingPayments' => $pendingPayments,
                'activeTickets' => $activeTickets,
                'revenue' => $revenue,
            ],
            'recentOrders' => $recentOrders,
        ]);
    }

    public function orders(): string
    {
        $filter = trim((string) ($this->request->getGet('bayar') ?? ''));
        $model = (new OrderModel())
            ->select('pesanan.*, users.nama_lengkap, users.username')
            ->join('users', 'users.id = pesanan.user_id', 'left');

        if ($filter !== '') {
            $model->where('pesanan.status_pembayaran', $filter);
        }

        $orders = $model->orderBy('pesanan.id', 'DESC')->findAll();
        $itemModel = new OrderItemModel();

        foreach ($orders as &$order) {
            $order['items'] = $itemModel
                ->select('detail_pesanan.*, produk.nama_produk, produk.kode_sku')
                ->join('produk', 'produk.id = detail_pesanan.produk_id', 'left')
                ->where('pesanan_id', (int) $order['id'])
                ->findAll();
        }
        unset($order);

        return $this->render('admin/pesanan', [
            'title' => 'Validasi Pembayaran & Pesanan - Admin KIT/CHEN',
            'admin_menu' => 'pesanan',
            'orders' => $orders,
            'paymentFilter' => $filter,
        ]);
    }

    public function validatePayment(int $id): RedirectResponse
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($id);
        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $nextStatus = $order['status_pesanan'] === 'Menunggu Pembayaran' ? 'Diproses' : $order['status_pesanan'];
        $orderModel->update($id, [
            'status_pembayaran' => 'Tervalidasi',
            'status_pesanan' => $nextStatus,
        ]);

        return redirect()->back()->with('success', 'Pembayaran #' . $order['nomor_pesanan'] . ' berhasil divalidasi.');
    }

    public function rejectPayment(int $id): RedirectResponse
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($id);
        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $orderModel->update($id, [
            'status_pembayaran' => 'Ditolak',
            'status_pesanan' => 'Dibatalkan',
        ]);

        return redirect()->back()->with('success', 'Pembayaran #' . $order['nomor_pesanan'] . ' ditolak.');
    }

    public function updateOrderStatus(int $id): RedirectResponse
    {
        $status = trim((string) $this->request->getPost('status_pesanan'));
        $notes = trim((string) $this->request->getPost('catatan_admin'));

        (new OrderModel())->update($id, [
            'status_pesanan' => $status,
            'catatan_admin' => $notes !== '' ? $notes : null,
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function products(): string
    {
        $products = (new ProductModel())->orderBy('id', 'DESC')->findAll();

        return $this->render('admin/produk', [
            'title' => 'Kelola Produk - Admin KIT/CHEN',
            'admin_menu' => 'produk',
            'products' => $products,
        ]);
    }

    public function productForm(?int $id = null): string|RedirectResponse
    {
        $product = null;
        if ($id !== null) {
            $product = (new ProductModel())->find($id);
            if (! $product) {
                return redirect()->to('/admin/produk')->with('error', 'Produk tidak ditemukan.');
            }
        }

        return $this->render('admin/produk_form', [
            'title' => ($product ? 'Edit Produk' : 'Tambah Produk') . ' - Admin KIT/CHEN',
            'admin_menu' => 'produk',
            'product' => $product,
            'categories' => KitchenCatalog::categories(),
        ]);
    }

    public function saveProduct(): RedirectResponse
    {
        $id = (int) ($this->request->getPost('id') ?? 0);
        $sku = strtoupper(trim((string) $this->request->getPost('kode_sku')));
        $name = trim((string) $this->request->getPost('nama_produk'));
        $category = trim((string) $this->request->getPost('kategori'));
        $price = (float) $this->request->getPost('harga');
        $wholesale = (float) ($this->request->getPost('harga_grosir') ?: $price);
        $minWholesale = max(1, (int) ($this->request->getPost('min_grosir') ?: 2));
        $stock = max(0, (int) $this->request->getPost('stok'));

        if ($sku === '' || $name === '' || $price <= 0) {
            return redirect()->back()->withInput()->with('error', 'SKU, Nama Produk, dan Harga wajib diisi dengan benar.');
        }

        $gambarPath = trim((string) $this->request->getPost('gambar'));
        $file = $this->request->getFile('gambar_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);
            $gambarPath = 'uploads/products/' . $newName;
        }

        $data = [
            'kode_sku' => $sku,
            'nama_produk' => $name,
            'kategori' => $category,
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
            'harga' => $price,
            'harga_grosir' => $wholesale,
            'min_grosir' => $minWholesale,
            'stok' => $stock,
            'badge' => strtoupper(trim((string) ($this->request->getPost('badge') ?: 'READY STOCK'))),
            'siap_grafir' => $this->request->getPost('siap_grafir') ? 1 : 0,
            'garansi' => trim((string) ($this->request->getPost('garansi') ?: '1 Tahun Garansi Resmi')),
            'gambar' => $gambarPath,
        ];

        $model = new ProductModel();
        if ($id > 0) {
            $model->update($id, $data);
            return redirect()->to('/admin/produk')->with('success', 'Produk berhasil diperbarui.');
        }

        $model->insert($data);
        return redirect()->to('/admin/produk')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function deleteProduct(int $id): RedirectResponse
    {
        (new ProductModel())->delete($id);
        return redirect()->to('/admin/produk')->with('success', 'Produk berhasil dihapus.');
    }

    public function tickets(): string
    {
        $tickets = (new ServiceTicketModel())
            ->select('tiket_layanan.*, users.nama_lengkap')
            ->join('users', 'users.id = tiket_layanan.user_id', 'left')
            ->orderBy('tiket_layanan.id', 'DESC')
            ->findAll();

        return $this->render('admin/layanan', [
            'title' => 'Layanan Purna Jual - Admin KIT/CHEN',
            'admin_menu' => 'layanan',
            'tickets' => $tickets,
        ]);
    }

    public function updateTicket(int $id): RedirectResponse
    {
        (new ServiceTicketModel())->update($id, [
            'status_tiket' => trim((string) $this->request->getPost('status_tiket')),
            'catatan_teknisi' => trim((string) $this->request->getPost('catatan_teknisi')),
        ]);

        return redirect()->back()->with('success', 'Status tiket layanan diperbarui.');
    }

    public function users(): string
    {
        $users = (new UserModel())->orderBy('id', 'DESC')->findAll();

        return $this->render('admin/pengguna', [
            'title' => 'Daftar Pengguna - Admin KIT/CHEN',
            'admin_menu' => 'pengguna',
            'users' => $users,
        ]);
    }
}
