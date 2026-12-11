<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username',
        'nama_lengkap',
        'nama_bisnis',
        'email',
        'no_telepon',
        'password_hash',
        'role',
        'alamat_pengiriman',
    ];
    protected $useTimestamps = false;

    public function findByIdentity(string $identity): ?array
    {
        return $this->groupStart()
            ->where('username', $identity)
            ->orWhere('email', $identity)
            ->orWhere('no_telepon', $identity)
            ->groupEnd()
            ->first();
    }
}
