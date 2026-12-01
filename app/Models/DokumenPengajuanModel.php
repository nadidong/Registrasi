<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumenPengajuanModel extends Model
{
    protected $table            = 'dokumen_pengajuan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'pengajuan_id',
        'jenis_dokumen',
        'nama_file',
        'created_at',
    ];

    protected $useTimestamps = false;
}
