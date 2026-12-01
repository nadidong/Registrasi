<?php

namespace App\Models;

use CodeIgniter\Model;

class KontakDaruratModel extends Model
{
    protected $table            = 'kontak_darurat';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'peserta_id',
        'nama_kontak',
        'hubungan',
        'no_hp',
        'email'
    ];

    protected $useTimestamps = false;
}
