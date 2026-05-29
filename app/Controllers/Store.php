<?php

namespace App\Controllers;

use App\Models\StoreModel;
use App\Models\CraftModel;

class Store extends BaseController
{
    public function index()
    {
        $model = new StoreModel();

        $data['stores'] = $model->findAll();

        return view('store/index', $data);
    }

    public function create()
    {
        $craftModel = new CraftModel();

        $data['crafts'] = $craftModel->findAll();

        return view('store/create', $data);
    }

    public function store()
    {
        $model = new StoreModel();

        $model->save([

            'craft_id'
                => $this->request->getPost('craft_id'),

            'nama_toko'
                => $this->request->getPost('nama_toko'),

            'lokasi'
                => $this->request->getPost('lokasi'),

            'harga'
                => $this->request->getPost('harga')

        ]);

        return redirect()->to('/store');
    }

    // ================= EDIT =================

    public function edit($id)
    {
        $model = new StoreModel();

        $data['store']
            = $model->find($id);

        return view('store/edit', $data);
    }

    // ================= UPDATE =================

    public function update($id)
    {
        $model = new StoreModel();

        $model->update($id, [

            'nama_toko'
                => $this->request->getPost('nama_toko'),

            'lokasi'
                => $this->request->getPost('lokasi'),

            'harga'
                => $this->request->getPost('harga')

        ]);

        return redirect()->to('/store');
    }

    // ================= DELETE =================

    public function delete($id)
    {
        $model = new StoreModel();

        $model->delete($id);

        return redirect()->to('/store');
    }
}
