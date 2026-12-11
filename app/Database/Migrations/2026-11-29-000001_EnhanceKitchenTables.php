<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnhanceKitchenTables extends Migration
{
    public function up(): void
    {
        // 1. users: add username & role
        if (! $this->db->fieldExists('username', 'users')) {
            $this->forge->addColumn('users', [
                'username' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'id'],
            ]);
        }
        if (! $this->db->fieldExists('role', 'users')) {
            $this->forge->addColumn('users', [
                'role' => ['type' => 'ENUM', 'constraint' => ['admin', 'customer'], 'default' => 'customer', 'after' => 'password_hash'],
            ]);
        }

        // 2. produk: add deskripsi, harga_grosir, min_grosir, badge, siap_grafir, garansi
        $produkCols = [];
        if (! $this->db->fieldExists('deskripsi', 'produk')) {
            $produkCols['deskripsi'] = ['type' => 'TEXT', 'null' => true, 'after' => 'kategori'];
        }
        if (! $this->db->fieldExists('harga_grosir', 'produk')) {
            $produkCols['harga_grosir'] = ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true, 'after' => 'harga'];
        }
        if (! $this->db->fieldExists('min_grosir', 'produk')) {
            $produkCols['min_grosir'] = ['type' => 'INT', 'constraint' => 11, 'default' => 2, 'after' => 'harga_grosir'];
        }
        if (! $this->db->fieldExists('badge', 'produk')) {
            $produkCols['badge'] = ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'READY STOCK', 'after' => 'stok'];
        }
        if (! $this->db->fieldExists('siap_grafir', 'produk')) {
            $produkCols['siap_grafir'] = ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'badge'];
        }
        if (! $this->db->fieldExists('garansi', 'produk')) {
            $produkCols['garansi'] = ['type' => 'VARCHAR', 'constraint' => 100, 'default' => '1 Tahun Garansi Resmi', 'after' => 'siap_grafir'];
        }
        if ($produkCols !== []) {
            $this->forge->addColumn('produk', $produkCols);
        }

        // 3. pesanan: add payment & shipping fields
        $pesananCols = [];
        if (! $this->db->fieldExists('nama_penerima', 'pesanan')) {
            $pesananCols['nama_penerima'] = ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'user_id'];
        }
        if (! $this->db->fieldExists('no_hp_penerima', 'pesanan')) {
            $pesananCols['no_hp_penerima'] = ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true, 'after' => 'nama_penerima'];
        }
        if (! $this->db->fieldExists('alamat_penerima', 'pesanan')) {
            $pesananCols['alamat_penerima'] = ['type' => 'TEXT', 'null' => true, 'after' => 'no_hp_penerima'];
        }
        if (! $this->db->fieldExists('metode_pembayaran', 'pesanan')) {
            $pesananCols['metode_pembayaran'] = ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Transfer Bank Virtual Account', 'after' => 'total_harga'];
        }
        if (! $this->db->fieldExists('status_pembayaran', 'pesanan')) {
            $pesananCols['status_pembayaran'] = ['type' => 'ENUM', 'constraint' => ['Menunggu Validasi', 'Tervalidasi', 'Ditolak'], 'default' => 'Menunggu Validasi', 'after' => 'metode_pembayaran'];
        }
        if (! $this->db->fieldExists('catatan_admin', 'pesanan')) {
            $pesananCols['catatan_admin'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'status_pesanan'];
        }
        if ($pesananCols !== []) {
            $this->forge->addColumn('pesanan', $pesananCols);
        }

        // Ensure status_pesanan supports clean lifecycle values
        $this->db->query("ALTER TABLE pesanan MODIFY COLUMN status_pesanan VARCHAR(50) DEFAULT 'Menunggu Pembayaran'");

        // 4. detail_pesanan: add catatan_grafir
        if (! $this->db->fieldExists('catatan_grafir', 'detail_pesanan')) {
            $this->forge->addColumn('detail_pesanan', [
                'catatan_grafir' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'harga_satuan'],
            ]);
        }

        // 5. tiket_layanan: allow nullable pesanan_id & tanggal_kunjungan, add nama_produk
        $this->db->query('ALTER TABLE tiket_layanan MODIFY COLUMN pesanan_id INT(11) NULL');
        $this->db->query('ALTER TABLE tiket_layanan MODIFY COLUMN tanggal_kunjungan DATE NULL');
        $this->db->query("ALTER TABLE tiket_layanan MODIFY COLUMN status_tiket VARCHAR(50) DEFAULT 'Menunggu Konfirmasi'");
        if (! $this->db->fieldExists('nama_produk', 'tiket_layanan')) {
            $this->forge->addColumn('tiket_layanan', [
                'nama_produk' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'pesanan_id'],
            ]);
        }
    }

    public function down(): void
    {
        // Keep existing base tables intact
    }
}
