<?php

namespace App\Models;

use CodeIgniter\Model;

class KontakDaruratPengajuanModel extends Model
{
    protected $table            = 'kontak_darurat_pengajuan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'pengajuan_id',
        'nama',
        'hubungan',
        'alamat',
        'no_hp',
        'email',
        'created_at'
    ];

    protected $useTimestamps = false;
}
