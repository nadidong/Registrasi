<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailDataDiriModel extends Model
{
    protected $table            = 'detail_data_diri';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'pengajuan_id',
        'nik',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_ibu_kandung',
        'no_hp',
        'alamat_ktp',
        'domisili',
        'nomor_rekening',
        'no_kk',
        'created_at'
    ];

    protected $useTimestamps = false;
}
