<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceJasaModel extends Model
{
    protected $table            = 'service_jasa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'service_id',
        'jasa_id',
        'nama_jasa',
        'biaya',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
