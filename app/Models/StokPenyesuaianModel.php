<?php

namespace App\Models;

use CodeIgniter\Model;

class StokPenyesuaianModel extends Model
{
    protected $table            = 'stok_penyesuaian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'no_penyesuaian',
        'tanggal_penyesuaian',
        'barang_id',
        'kode_barang',
        'nama_barang',
        'satuan',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'jenis',
        'alasan',
        'catatan',
        'user_id',
        'status',
        'dibatalkan_oleh',
        'dibatalkan_pada',
        'catatan_pembatalan',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
