<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function processLogin()
    {
        $model = new UserModel();

        $email = $this->request->getPost('email');

        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        if ($user && $password == $user['password']) {

            session()->set([

                'id' => $user['id'],

                'name' => $user['name'],

                'role' => $user['role'],

                'logged_in' => true

            ]);

            return redirect()->to('/dashboard');

        } else {

            return redirect()->back()->with(
                'error',
                'Login gagal'
            );
        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}