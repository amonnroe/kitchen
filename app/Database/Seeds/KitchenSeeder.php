<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KitchenSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User (username: admin, password: admin123)
        $existingAdmin = $this->db->table('users')->where('username', 'admin')->get()->getRowArray();
        if (! $existingAdmin) {
            $this->db->table('users')->insert([
                'username' => 'admin',
                'nama_lengkap' => 'Administrator KIT/CHEN',
                'nama_bisnis' => 'KIT/CHEN Official',
                'email' => 'admin@kitchen.id',
                'no_telepon' => '081200000001',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'alamat_pengiriman' => 'Jl. Sutomo No. 142, Medan',
            ]);
        }

        // 2. Seed Produk
        if ($this->db->table('produk')->countAllResults() === 0) {
            $products = [
                [
                    'kode_sku' => 'ESP-PRO-2G',
                    'nama_produk' => 'Commercial 2-Group Espresso Machine Pro-Barista 3200W',
                    'kategori' => 'espresso',
                    'deskripsi' => 'Dual boiler rotary pump independen dengan pre-infusion otomatis untuk kafe volume tinggi.',
                    'harga' => 48500000,
                    'harga_grosir' => 42000000,
                    'min_grosir' => 2,
                    'stok' => 8,
                    'badge' => 'READY STOCK',
                    'siap_grafir' => 1,
                    'garansi' => '2 Tahun Servis & Sparepart',
                    'gambar' => 'https://images.unsplash.com/photo-1587080413959-06b859fb107d?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'kode_sku' => 'HD-STV-4B',
                    'nama_produk' => '4-Burner Heavy Duty Gas Range with Oven',
                    'kategori' => 'cooking',
                    'deskripsi' => 'Stainless steel 304 anti karat dengan 4 tungku kuningan efisiensi api biru merata.',
                    'harga' => 29800000,
                    'harga_grosir' => 25400000,
                    'min_grosir' => 3,
                    'stok' => 5,
                    'badge' => 'BEST SELLER',
                    'siap_grafir' => 0,
                    'garansi' => '2 Tahun Servis & Sparepart',
                    'gambar' => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'kode_sku' => 'SS-TBL-180',
                    'nama_produk' => 'Stainless Steel 304 Prep Table 180cm',
                    'kategori' => 'stainless',
                    'deskripsi' => 'Meja kerja dapur food-grade dilengkapi undershelf kokoh, peredam getaran, dan kaki anti selip.',
                    'harga' => 4750000,
                    'harga_grosir' => 3800000,
                    'min_grosir' => 5,
                    'stok' => 20,
                    'badge' => 'FOOD GRADE SS304',
                    'siap_grafir' => 1,
                    'garansi' => '1 Tahun Garansi Konstruksi',
                    'gambar' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'kode_sku' => 'UC-CHL-300',
                    'nama_produk' => 'Commercial Undercounter Chiller 2-Door 300L',
                    'kategori' => 'chiller',
                    'deskripsi' => 'Suhu stabil +2°C hingga +8°C, gasket pintu anti-bakteri, dan sirkulasi kipas ganda.',
                    'harga' => 21500000,
                    'harga_grosir' => 18200000,
                    'min_grosir' => 2,
                    'stok' => 6,
                    'badge' => 'HEMAT LISTRIK',
                    'siap_grafir' => 0,
                    'garansi' => '2 Tahun Kompresor',
                    'gambar' => 'https://images.unsplash.com/photo-1571175443880-49e1d25b2bc5?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'kode_sku' => 'BKR-SPR-20L',
                    'nama_produk' => 'Spiral Dough Mixer 20L 1.5HP Commercial',
                    'kategori' => 'bakery',
                    'deskripsi' => 'Dua kecepatan putar dengan mangkuk stainless berputar sinkron untuk adonan kalis cepat.',
                    'harga' => 16200000,
                    'harga_grosir' => 13800000,
                    'min_grosir' => 3,
                    'stok' => 7,
                    'badge' => 'MOTOR TEMBAGA',
                    'siap_grafir' => 0,
                    'garansi' => '2 Tahun Motor & Gear',
                    'gambar' => 'https://images.unsplash.com/photo-1590794056226-79ef3a8147e1?auto=format&fit=crop&w=800&q=80',
                ],
                [
                    'kode_sku' => 'KNF-GER-24',
                    'nama_produk' => 'German High-Carbon Steel Chef Knife 24cm',
                    'kategori' => 'utensils',
                    'deskripsi' => 'Kekerasan 58 HRC dengan ketajaman presisi tahan lama, mendukung ukiran grafir nama atau logo resto.',
                    'harga' => 695000,
                    'harga_grosir' => 520000,
                    'min_grosir' => 12,
                    'stok' => 45,
                    'badge' => 'GRATIS GRAFIR',
                    'siap_grafir' => 1,
                    'garansi' => '1 Tahun Garansi Produk',
                    'gambar' => 'https://images.unsplash.com/photo-1593618998160-e34014e67546?auto=format&fit=crop&w=800&q=80',
                ],
            ];

            $this->db->table('produk')->insertBatch($products);
        }
    }
}
