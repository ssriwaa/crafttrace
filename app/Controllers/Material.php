<?php
namespace App\Controllers;
use App\Models\MaterialModel;

class Material extends BaseController
{
    public function index()
    {
        $model = new MaterialModel();

        $data['materials']
            = $model->findAll();

        return view('materials/index', $data);
    }

    public function create()
    {
        return view('materials/create');
    }

    public function store()
    {
        $model = new MaterialModel();

        $model->save([

            'supplier_id'
                => session()->get('id'),

            'nama_bahan'
                => $this->request->getPost('nama_bahan'),

            'warna'
                => $this->request->getPost('warna'),

            'asal_bahan'
                => $this->request->getPost('asal_bahan'),

            'batch_code'
                => $this->request->getPost('batch_code')

        ]);

        return redirect()->to('/materials');
    }

    public function edit($id)
    {
        $model = new MaterialModel();

        $data['material']
            = $model->find($id);

        return view('materials/edit', $data);
    }

    public function update($id)
    {
        $model = new MaterialModel();

        $model->update($id, [

            'nama_bahan'
                => $this->request->getPost('nama_bahan'),

            'warna'
                => $this->request->getPost('warna'),

            'asal_bahan'
                => $this->request->getPost('asal_bahan'),

            'batch_code'
                => $this->request->getPost('batch_code')

        ]);

        return redirect()->to('/materials');
    }

    public function delete($id)
    {
        $model = new MaterialModel();

        $model->delete($id);

        return redirect()->to('/materials');
    }
}
