<?php

namespace App\Models;

use CodeIgniter\Model;

class CraftModel extends Model
{
    protected $table = 'crafts';

    protected $primaryKey = 'id';

    protected $allowedFields = [

        'material_id',

        'nama_produk',

        'teknik',

        'tanggal_produksi',

        'foto_produk',

        'pengrajin'

    ];
}