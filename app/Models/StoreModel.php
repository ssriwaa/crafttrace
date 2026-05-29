<?php

namespace App\Models;

use CodeIgniter\Model;

class StoreModel extends Model
{
    protected $table = 'stores';

    protected $primaryKey = 'id';

    protected $allowedFields = [

        'craft_id',

        'nama_toko',

        'lokasi',

        'harga'

    ];
}