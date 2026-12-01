<?php

namespace App\Models;

use CodeIgniter\Model;

class SusunanKeluargaModel extends Model
{
    protected $table            = 'susunan_keluarga';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'pengajuan_id',
        'hubungan',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_hp',
        'email',
        'created_at',
    ];

    protected $useTimestamps = false;
}
