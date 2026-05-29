<?php

namespace App\Controllers;

use App\Models\CraftModel;
use App\Models\MaterialModel;

class Craft extends BaseController
{
    public function index()
    {
        $model = new CraftModel();

        $data['crafts'] = $model->findAll();

        return view('craft/index', $data);
    }

  
public function create()
{
    $materialModel = new MaterialModel();

    $data['materials']
        = $materialModel->findAll();

    return view('craft/create', $data);
}



    public function store()
    {
        $model = new CraftModel();

        $model->save([

            'material_id'
                => $this->request->getPost('material_id'),

            'nama_produk'
                => $this->request->getPost('nama_produk'),

            'teknik'
                => $this->request->getPost('teknik'),

            'tanggal_produksi'
                => $this->request->getPost('tanggal_produksi'),

            'pengrajin'
                => session()->get('name')

        ]);

        return redirect()->to('/craft');
    }

    public function delete($id)
    {
        $model = new CraftModel();

        $model->delete($id);

        return redirect()->to('/craft');
    }
}