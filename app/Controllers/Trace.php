<?php

namespace App\Controllers;

use App\Models\StoreModel;

class Trace extends BaseController
{
    public function index($id)
    {
        $storeModel = new StoreModel();

        $data['trace']
            = $storeModel
            ->join('crafts', 'crafts.id = stores.craft_id')
            ->join('materials', 'materials.id = crafts.material_id')
            ->find($id);

        return view('trace/index', $data);
    }
}

