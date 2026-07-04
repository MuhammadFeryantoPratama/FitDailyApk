<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\WorkoutModel;
use App\Models\PackageModel;

class Admin extends BaseController
{
    protected $userModel;
    protected $workoutModel;
    protected $packageModel;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->workoutModel = new WorkoutModel();
        $this->packageModel = new PackageModel();
        $this->db = \Config\Database::connect();
    }

    /**
     * Check if the logged-in user is the admin.
     */
    private function isAdmin(): bool
    {
        return session()->get('email') === 'adminfitdaily@gmail.com';
    }

    /**
     * Admin Dashboard Redirect
     */
    public function index()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }

        return redirect()->to('/admin/users');
    }


    /**
     * List all users with search functionality.
     */
    public function users()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }

        $search = $this->request->getGet('search');

        $builder = $this->userModel;

        if ($search) {
            $builder = $builder->groupStart()
                ->like('nama', $search)
                ->orLike('email', $search)
                ->orLike('username', $search)
                ->groupEnd();
        }

        $users = $builder->orderBy('created_at', 'DESC')
            ->paginate(10);

        $data = [
            'title'  => 'Manage Users',
            'users'  => $users,
            'pager'  => $this->userModel->pager,
            'search' => $search,
        ];

        return view('admin/users', $data);
    }

    /**
     * Delete a user (cannot delete self).
     */
    public function deleteUser($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            session()->setFlashdata('error', 'User tidak ditemukan.');
            return redirect()->to('/admin/users');
        }

        // Prevent admin from deleting themselves
        if ($user['email'] === 'adminfitdaily@gmail.com') {
            session()->setFlashdata('error', 'Tidak dapat menghapus akun admin.');
            return redirect()->to('/admin/users');
        }

        $this->userModel->delete($id);

        session()->setFlashdata('success', 'User berhasil dihapus.');
        return redirect()->to('/admin/users');
    }

    /**
     * Toggle user status (Active/Inactive)
     */
    public function toggleStatus($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            session()->setFlashdata('error', 'User tidak ditemukan.');
            return redirect()->to('/admin/users');
        }

        if ($user['email'] === 'adminfitdaily@gmail.com') {
            session()->setFlashdata('error', 'Tidak dapat menonaktifkan akun admin.');
            return redirect()->to('/admin/users');
        }

        $newStatus = (isset($user['status']) && $user['status'] === 'Inactive') ? 'Active' : 'Inactive';
        
        $this->userModel->update($id, ['status' => $newStatus]);

        session()->setFlashdata('success', "Status user berhasil diubah menjadi {$newStatus}.");
        return redirect()->to('/admin/users');
    }


}
