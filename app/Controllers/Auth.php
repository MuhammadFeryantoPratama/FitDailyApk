<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/register');
    }

    public function registerProcess()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'nama'     => 'required|min_length[3]',
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', 'Data tidak valid. Pastikan semua field terisi dengan benar.');
        }

        $userModel = new UserModel();

        $email = $this->request->getPost('email');

        // cek email sudah ada atau belum
        $existingUser = $userModel
            ->where('email', $email)
            ->first();

        // kalau email sudah ada
        if ($existingUser) {
            session()->setFlashdata(
                'error',
                'Email sudah terdaftar!'
            );

            return redirect()->to('/register');
        }

        // simpan user baru
        $userModel->save([
            'nama' => $this->request->getPost('nama'),
            'email' => $email,
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            )
        ]);

        session()->setFlashdata(
            'success',
            'Register berhasil! Silakan login.'
        );

        return redirect()->to('/login');
    }

    public function loginProcess()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {

            session()->set([
                'id' => $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'logged_in' => true
            ]);

            return redirect()->to('/dashboard');
        }

        session()->setFlashdata('error', 'Email atau password salah!');
        return redirect()->back();
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
