<?php

namespace App\Controllers;
use App\Models\CraftModel;
use App\Models\MaterialModel;
class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {

            return redirect()->to('/login');
        }

        $role = session()->get('role');

        // ================= SUPPLIER =================

        if ($role == 'supplier') {

            $materialModel = new MaterialModel();

            $data['total_bahan']
                = $materialModel->countAll();

            return view('supplier/dashboard', $data);
        }

        // ================= PENGRAJIN =================

      if ($role == 'pengrajin') {

    $craftModel = new CraftModel();
    $materialModel = new MaterialModel();

    $data['total_produk']
        = $craftModel->countAll();

    $data['materials']
        = $materialModel->findAll();

    return view('pengrajin/dashboard', $data);
}

        // ================= TOKO =================


if ($role == 'toko') {

    $craftModel = new CraftModel();

    $data['total_produk']
        = $craftModel->countAll();

    $data['crafts']
        = $craftModel->findAll();

    return view('toko/dashboard', $data);
}
    }
}