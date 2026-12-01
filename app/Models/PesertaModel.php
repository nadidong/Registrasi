<?php

namespace App\Models;

use CodeIgniter\Model;

class PesertaModel extends Model
{
    protected $table            = 'peserta';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'user_id',
        'nomor_kpj',
        'tanggal_lahir',
        'alamat',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
}