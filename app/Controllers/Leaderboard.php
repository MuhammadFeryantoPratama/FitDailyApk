<?php

namespace App\Controllers;

use App\Models\UserModel;

class Leaderboard extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        $data['users'] = $userModel
            ->orderBy('poin', 'DESC')
            ->findAll(50);

        // Current user rank
        $allUsers = $userModel->orderBy('poin', 'DESC')->findAll();
        $data['myRank'] = 0;
        foreach ($allUsers as $i => $u) {
            if ($u['id'] == session()->get('id')) {
                $data['myRank'] = $i + 1;
                break;
            }
        }

        $data['myPoin'] = 0;
        $currentUser = $userModel->find(session()->get('id'));
        if ($currentUser) {
            $data['myPoin'] = $currentUser['poin'] ?? 0;
        }

        return view('leaderboard/index', $data);
    }
}
