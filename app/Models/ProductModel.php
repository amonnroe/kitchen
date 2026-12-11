<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_sku',
        'nama_produk',
        'kategori',
        'deskripsi',
        'harga',
        'harga_grosir',
        'min_grosir',
        'stok',
        'badge',
        'siap_grafir',
        'garansi',
        'gambar',
    ];
    protected $useTimestamps = false;
}
