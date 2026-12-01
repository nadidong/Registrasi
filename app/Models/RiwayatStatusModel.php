<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatStatusModel extends Model
{
    protected $table            = 'riwayat_status';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'registrasi_ulang_id',
        'status_sebelumnya',
        'status_baru',
        'catatan',
        'petugas_id',
        'created_at',
    ];

    protected $useTimestamps = false;
}
