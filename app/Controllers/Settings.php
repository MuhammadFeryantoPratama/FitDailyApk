<?php

namespace App\Controllers;

use App\Models\UserModel;

class Settings extends BaseController
{
    public function index()
    {
        $userId = session()->get('id');
        $userModel = new UserModel();
        $db = \Config\Database::connect();
        
        // Ensure columns exist (for backward compatibility during dev)
        $forge = \Config\Database::forge();
        if (!$db->fieldExists('bahasa', 'users')) {
            $forge->addColumn('users', [
                'bahasa' => [
                    'type' => 'VARCHAR',
                    'constraint' => 10,
                    'default' => 'id'
                ]
            ]);
        }
        if (!$db->fieldExists('pengingat_harian', 'users')) {
            $forge->addColumn('users', [
                'pengingat_harian' => [
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 1
                ]
            ]);
        }

        $data['user'] = $userModel->find($userId);

        return view('settings/index', $data);
    }

    public function updateEmail()
    {
        $userId = session()->get('id');
        $userModel = new UserModel();
        
        $rules = [
            'email' => [
                'rules' => 'required|valid_email|is_unique[users.email,id,' . $userId . ']',
                'errors' => [
                    'required' => 'Email is required.',
                    'valid_email' => 'Invalid email format.',
                    'is_unique' => 'This email is already registered to another account.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', $this->validator->getErrors());
        }

        $newEmail = $this->request->getPost('email');
        
        // Cek jika Gmail (optional: validasi khusus gmail)
        // if (!str_ends_with(strtolower($newEmail), '@gmail.com')) {
        //    return redirect()->back()->with('error', 'Hanya alamat @gmail.com yang diperbolehkan.');
        // }

        $userModel->update($userId, ['email' => $newEmail]);

        return redirect()->to('/settings')->with('success', 'Email address updated successfully!');
    }

    public function updatePassword()
    {
        $userId = session()->get('id');
        $userModel = new UserModel();
        
        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[6]',
            'konfirmasi_password' => 'required|matches[password_baru]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Password validation failed. Ensure minimum 6 characters and matching confirmation.');
        }

        $user = $userModel->find($userId);
        $oldPass = $this->request->getPost('password_lama');
        $newPass = $this->request->getPost('password_baru');

        if (!password_verify($oldPass, $user['password'])) {
            return redirect()->back()->with('error', 'Old password does not match.');
        }

        $userModel->update($userId, [
            'password' => password_hash($newPass, PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/settings')->with('success', 'Password updated successfully!');
    }

    public function updatePreferences()
    {
        $userId = session()->get('id');
        $userModel = new UserModel();

        $bahasa = $this->request->getPost('bahasa');
        $pengingat = $this->request->getPost('pengingat_harian') ? 1 : 0;

        $userModel->update($userId, [
            'bahasa' => $bahasa,
            'pengingat_harian' => $pengingat
        ]);

        return redirect()->to('/settings')->with('success', 'Preferences saved successfully!');
    }

    public function deleteAccount()
    {
        $userId = session()->get('id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        $password = $this->request->getPost('password_konfirmasi');

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Incorrect password, failed to delete account.');
        }

        // Hapus akun dan semua relasinya (via CASCADE di database)
        $userModel->delete($userId);
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Account permanently deleted successfully.');
    }
}
