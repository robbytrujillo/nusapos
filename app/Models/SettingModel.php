<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'app_setting';
    protected $primaryKey       = 'setting_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'logo',
        'favicon',
        'nama_aplikasi',
        'judul_aplikasi',
        'tagline',
        'nama_perusahaan',
        'pajak_persen',
        'nota_penjualan_ukuran',
    ];
}
