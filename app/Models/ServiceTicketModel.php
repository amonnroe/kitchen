<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceTicketModel extends Model
{
    protected $table = 'tiket_layanan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nomor_tiket',
        'user_id',
        'pesanan_id',
        'nama_produk',
        'jenis_kendala',
        'deskripsi_kendala',
        'bukti_foto',
        'tanggal_kunjungan',
        'status_tiket',
        'catatan_teknisi',
    ];
    protected $useTimestamps = false;
}
