<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nomor_pesanan',
        'user_id',
        'nama_penerima',
        'no_hp_penerima',
        'alamat_penerima',
        'total_harga',
        'metode_pembayaran',
        'file_grafir',
        'catatan_grafir',
        'status_pembayaran',
        'status_pesanan',
        'catatan_admin',
        'garansi_berakhir',
    ];
    protected $useTimestamps = false;
}
