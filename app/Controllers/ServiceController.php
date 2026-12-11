<?php

namespace App\Controllers;

use App\Libraries\KitchenCatalog;
use App\Models\ServiceTicketModel;
use CodeIgniter\HTTP\RedirectResponse;

class ServiceController extends BaseController
{
    public function engraving(): string
    {
        $engraveProducts = array_values(array_filter(
            KitchenCatalog::products(),
            static fn(array $p): bool => (bool) ($p['engrave_ready'] ?? false)
        ));

        return $this->render('pages/kustomisasi_grafir', [
            'title' => 'Kustomisasi Grafir - KIT/CHEN',
            'active_menu' => 'grafir',
            'engraveProducts' => $engraveProducts,
        ]);
    }

    public function afterSales(): string
    {
        $user = $this->session->get('user');
        $query = trim((string) ($this->request->getGet('tiket') ?? ''));

        $model = new ServiceTicketModel();
        if ($user && ($user['role'] ?? '') !== 'admin') {
            $model->where('user_id', (int) $user['id']);
        }

        if ($query !== '') {
            $model->groupStart()
                ->like('nomor_tiket', $query)
                ->orLike('nama_produk', $query)
                ->orLike('jenis_kendala', $query)
                ->groupEnd();
        }

        $rows = $model->orderBy('id', 'DESC')->findAll();
        $tickets = array_map(static fn(array $r): array => [
            'id' => (string) $r['nomor_tiket'],
            'product' => (string) ($r['nama_produk'] ?? '-'),
            'type' => (string) $r['jenis_kendala'],
            'date' => date('d M Y', strtotime((string) $r['created_at'])),
            'status' => (string) $r['status_tiket'],
            'notes' => (string) $r['deskripsi_kendala'],
        ], $rows);

        return $this->render('pages/purna_jual', [
            'title' => 'Layanan Purna Jual - KIT/CHEN',
            'active_menu' => 'purna-jual',
            'tickets' => $tickets,
            'ticketQuery' => $query,
            'products' => KitchenCatalog::products(),
        ]);
    }

    public function submitTicket(): RedirectResponse
    {
        $user = $this->session->get('user');
        if (! $user) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu untuk mengajukan tiket layanan.');
        }

        $product = trim((string) $this->request->getPost('product'));
        $type = trim((string) $this->request->getPost('type'));
        $notes = trim((string) $this->request->getPost('notes'));

        if ($product === '' || $type === '') {
            return redirect()->back()->with('error', 'Pilih produk dan jenis layanan terlebih dahulu.');
        }

        (new ServiceTicketModel())->insert([
            'nomor_tiket' => 'SRV-' . date('Y') . '-' . random_int(100, 999),
            'user_id' => (int) $user['id'],
            'nama_produk' => $product,
            'jenis_kendala' => $type,
            'deskripsi_kendala' => $notes !== '' ? $notes : 'Permohonan layanan purna jual.',
            'status_tiket' => 'Menunggu Konfirmasi',
        ]);

        return redirect()->to('/purna-jual')->with('success', 'Tiket layanan purna jual berhasil diajukan.');
    }
}
