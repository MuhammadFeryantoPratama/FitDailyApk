<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login, redirect ke dashboard (atau admin)
        if (session()->get('logged_in')) {
            if (session()->get('email') === 'adminfitdaily@gmail.com') {
                return redirect()->to('/admin/users');
            }
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            if (session()->get('email') === 'adminfitdaily@gmail.com') {
                return redirect()->to('/admin/users');
            }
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
            return redirect()->back()->with('error', 'Invalid data. Please ensure all fields are correctly filled.');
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
                'Email is already registered!'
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
            'Registration successful! Please sign in.'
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

            if (isset($user['status']) && $user['status'] === 'Inactive') {
                session()->setFlashdata('error', 'Your account has been deactivated. Please contact support.');
                return redirect()->back();
            }

            session()->set([
                'id' => $user['id'],
                'nama' => $user['nama'],
                'username' => $user['username'] ?? null,
                'email' => $user['email'],
                'foto_profil' => $user['foto_profil'] ?? null,
                'logged_in' => true
            ]);

            if ($user['email'] === 'adminfitdaily@gmail.com') {
                return redirect()->to('/admin/users');
            }

            return redirect()->to('/dashboard');
        }

        session()->setFlashdata('error', 'Incorrect email or password!');
        return redirect()->back();
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
