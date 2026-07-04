<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $userId = session()->get('id');
        $data = $this->getProfileData($userId);
        $data['isOwnProfile'] = true;

        return view('profile/index', $data);
    }

    public function view($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/leaderboard')->with('error', 'User not found.');
        }

        $data = $this->getProfileData($id);
        $data['isOwnProfile'] = ($id == session()->get('id'));

        return view('profile/index', $data);
    }

    private function getProfileData($userId)
    {
        $userModel = new UserModel();
        $data['user'] = $userModel->find($userId);

        // Calculate Win Streak
        $db = \Config\Database::connect();
        
        // 1. Ambil dari commitment_logs (Paket)
        $allDates = [];
        if ($db->tableExists('commitment_logs') && $db->tableExists('user_commitments')) {
            $cLogs = $db->table('commitment_logs')
                ->select('commitment_logs.tanggal')
                ->join('user_commitments', 'user_commitments.id = commitment_logs.commitment_id')
                ->where('user_commitments.user_id', $userId)
                ->where('commitment_logs.status', 'Selesai')
                ->get()
                ->getResultArray();
            foreach ($cLogs as $c) {
                $allDates[] = $c['tanggal'];
            }
        }

        // 2. Ambil dari workouts (Menu Workout)
        if ($db->tableExists('workouts')) {
            $wLogs = $db->table('workouts')
                ->select('tanggal')
                ->where('user_id', $userId)
                ->where('status', 'Selesai')
                ->get()
                ->getResultArray();
            foreach ($wLogs as $w) {
                $allDates[] = $w['tanggal'];
            }
        }

        $allDates = array_unique($allDates);
        rsort($allDates); // Urutkan dari yang terbaru (DESC)

        $logs = [];
        foreach ($allDates as $d) {
            $logs[] = ['tanggal' => $d];
        }

        $currentStreak = 0;
        if (!empty($logs)) {
            $today = new \DateTime(date('Y-m-d'));
            $lastLogDate = new \DateTime($logs[0]['tanggal']);
            $diff = $today->diff($lastLogDate)->days;
            
            // If the latest log is today or yesterday, we have an active streak
            if ($diff <= 1) {
                $currentStreak = 1;
                $checkDate = clone $lastLogDate;
                
                for ($i = 1; $i < count($logs); $i++) {
                    $prevDate = new \DateTime($logs[$i]['tanggal']);
                    
                    // If it's the same day as previous log, skip (duplicate check-in)
                    if ($prevDate->format('Y-m-d') === $checkDate->format('Y-m-d')) {
                        continue;
                    }
                    
                    $checkDate->modify('-1 day');
                    
                    if ($prevDate->format('Y-m-d') === $checkDate->format('Y-m-d')) {
                        $currentStreak++;
                    } else {
                        break;
                    }
                }
            }
        }
        
        $data['currentStreak'] = $currentStreak;

        return $data;
    }

    public function edit()
    {
        $userModel = new UserModel();
        $userId = session()->get('id');
        $data['user'] = $userModel->find($userId);

        return view('profile/edit', $data);
    }

    public function update()
    {
        $userModel = new UserModel();
        $userId = session()->get('id');
        $user = $userModel->find($userId);

        $rules = [
            'nama' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Full name is required.',
                    'min_length' => 'Full name must be at least 3 characters.'
                ]
            ],
            'username' => [
                'rules' => 'permit_empty|min_length[3]|is_unique[users.username,id,' . $userId . ']',
                'errors' => [
                    'min_length' => 'Username must be at least 3 characters.',
                    'is_unique' => 'Username is already taken. Please choose another.'
                ]
            ]
        ];

        $foto = $this->request->getFile('foto_profil');
        if ($foto && $foto->isValid()) {
            $rules['foto_profil'] = [
                'rules' => 'max_size[foto_profil,2048]|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png,image/webp]',
                'errors' => [
                    'max_size' => 'Profile photo size must be less than 2MB.',
                    'is_image' => 'Uploaded file must be an image.',
                    'mime_in' => 'Photo format must be JPG, JPEG, PNG, or WEBP.'
                ]
            ];
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getErrors());
        }

        $usernameInput = $this->request->getPost('username');

        $updateData = [
            'nama' => $this->request->getPost('nama'),
            'username' => empty(trim($usernameInput)) ? null : trim($usernameInput),
        ];

        // Handle File Upload
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $newName = $foto->getRandomName();
            // Path: public/uploads/profiles
            $uploadPath = FCPATH . 'uploads/profiles';
            
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            $foto->move($uploadPath, $newName);
            $updateData['foto_profil'] = $newName;

            // Hapus foto lama jika ada
            if (!empty($user['foto_profil']) && file_exists($uploadPath . '/' . $user['foto_profil'])) {
                unlink($uploadPath . '/' . $user['foto_profil']);
            }
        }

        $userModel->update($userId, $updateData);

        // Update session
        $sessionData = [
            'nama' => $updateData['nama'],
            'username' => $updateData['username']
        ];
        if (isset($updateData['foto_profil'])) {
            $sessionData['foto_profil'] = $updateData['foto_profil'];
        }
        session()->set($sessionData);

        return redirect()->to('/profile')->with('success', 'Profile updated successfully!');
    }
}
