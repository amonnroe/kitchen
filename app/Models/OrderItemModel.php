<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'pesanan_id',
        'produk_id',
        'qty',
        'harga_satuan',
        'catatan_grafir',
        'grafir_id',
    ];
    protected $useTimestamps = false;
}
