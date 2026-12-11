<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEngravingUploadToOrders extends Migration
{
    public function up(): void
    {
        $cols = [];
        if (! $this->db->fieldExists('file_grafir', 'pesanan')) {
            $cols['file_grafir'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'metode_pembayaran'];
        }
        if (! $this->db->fieldExists('catatan_grafir', 'pesanan')) {
            $cols['catatan_grafir'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'file_grafir'];
        }
        if ($cols !== []) {
            $this->forge->addColumn('pesanan', $cols);
        }
    }

    public function down(): void
    {
        // Keep columns intact
    }
}
