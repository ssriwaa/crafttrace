<?php

namespace App\Models;

use CodeIgniter\Model;

class MaterialModel extends Model
{
    protected $table = 'materials';

    protected $primaryKey = 'id';

    protected $allowedFields = [

        'supplier_id',

        'nama_bahan',

        'warna',

        'asal_bahan',

        'batch_code',

        'created_at'

    ];
}