<?php

namespace App\Controllers;

use App\Models\PackageModel;
use App\Models\PackageDayModel;
use App\Models\PackageExerciseModel;
use App\Models\CommitmentModel;
use App\Models\CommitmentLogModel;
use App\Models\UserModel;

class Paket extends BaseController
{
    public function index()
    {
        $packageModel = new PackageModel();
        $commitmentModel = new CommitmentModel();
        $userId = session()->get('id');

        $packages = $packageModel->findAll();
        
        $order = ['Mudah' => 1, 'Sedang' => 2, 'Berat' => 3, 'Rekomendasi' => 4];
        usort($packages, function($a, $b) use ($order) {
            $rankA = $order[$a['tingkat']] ?? 99;
            $rankB = $order[$b['tingkat']] ?? 99;
            return $rankA <=> $rankB;
        });
        $data['packages'] = $packages;

        // Cek apakah user sudah punya commitment aktif
        $data['activeCommitment'] = $commitmentModel
            ->where('user_id', $userId)
            ->where('status', 'Aktif')
            ->first();

        return view('paket/index', $data);
    }

    public function detail($id)
    {
        $packageModel = new PackageModel();
        $dayModel = new PackageDayModel();
        $exerciseModel = new PackageExerciseModel();
        $commitmentModel = new CommitmentModel();
        $userId = session()->get('id');

        $data['package'] = $packageModel->find($id);
        if (!$data['package']) return redirect()->to('/paket');

        $days = $dayModel->where('package_id', $id)->orderBy('FIELD(hari, "Senin","Selasa","Rabu","Kamis","Jumat","Sabtu","Minggu")')->findAll();

        // Attach exercises to each day
        foreach ($days as &$day) {
            $day['exercises'] = $exerciseModel
                ->where('day_id', $day['id'])
                ->orderBy('urutan', 'ASC')
                ->findAll();
        }
        $data['days'] = $days;

        // Cek commitment aktif
        $data['activeCommitment'] = $commitmentModel
            ->where('user_id', $userId)
            ->where('status', 'Aktif')
            ->first();

        return view('paket/detail', $data);
    }

    public function commit($id)
    {
        $commitmentModel = new CommitmentModel();
        $packageModel = new PackageModel();
        $userId = session()->get('id');

        // Cek apakah sudah ada commitment aktif
        $existing = $commitmentModel
            ->where('user_id', $userId)
            ->where('status', 'Aktif')
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You already have an active package! Complete it first or cancel.');
        }

        $package = $packageModel->find($id);
        if (!$package) return redirect()->to('/paket');

        $tanggalMulai = date('Y-m-d');
        $tanggalSelesai = date('Y-m-d', strtotime("+{$package['durasi_hari']} days"));

        $commitmentModel->save([
            'user_id'          => $userId,
            'package_id'       => $id,
            'tanggal_mulai'    => $tanggalMulai,
            'tanggal_selesai'  => $tanggalSelesai,
            'status'           => 'Aktif',
            'hari_selesai'     => 0,
        ]);

        session()->setFlashdata('success', "You committed to the \"{$package['nama_paket']}\" package for {$package['durasi_hari']} days! 💪");
        return redirect()->to('/paket/commitment');
    }

    public function commitment()
    {
        $commitmentModel = new CommitmentModel();
        $packageModel = new PackageModel();
        $logModel = new CommitmentLogModel();
        $dayModel = new PackageDayModel();
        $exerciseModel = new PackageExerciseModel();
        $userId = session()->get('id');

        $commitment = $commitmentModel
            ->where('user_id', $userId)
            ->where('status', 'Aktif')
            ->first();

        if (!$commitment) {
            return redirect()->to('/paket')->with('error', 'No active package yet. Choose a package first!');
        }

        $data['commitment'] = $commitment;
        $data['package'] = $packageModel->find($commitment['package_id']);

        // Hitung hari ke berapa
        $start = new \DateTime($commitment['tanggal_mulai']);
        $today = new \DateTime(date('Y-m-d'));
        $data['hariKe'] = $start->diff($today)->days + 1;

        // Cek apakah hari ini sudah check-in
        $data['todayCheckedIn'] = $logModel
            ->where('commitment_id', $commitment['id'])
            ->where('tanggal', date('Y-m-d'))
            ->first();

        // Total check-ins
        $data['totalCheckIns'] = $logModel
            ->where('commitment_id', $commitment['id'])
            ->where('status', 'Selesai')
            ->countAllResults();

        // Hitung hari apa (Senin/Selasa/dst)
        $dayNames = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        $todayName = $dayNames[date('w')];
        $data['todayName'] = $todayName;

        // Ambil latihan hari ini
        $todayDay = $dayModel
            ->where('package_id', $commitment['package_id'])
            ->where('hari', $todayName)
            ->first();

        $data['todayDay'] = $todayDay;
        $data['todayExercises'] = [];
        if ($todayDay) {
            $data['todayExercises'] = $exerciseModel
                ->where('day_id', $todayDay['id'])
                ->orderBy('urutan', 'ASC')
                ->findAll();
        }

        // Log history (terakhir 7)
        $data['logs'] = $logModel
            ->where('commitment_id', $commitment['id'])
            ->orderBy('tanggal', 'DESC')
            ->findAll(7);

        return view('paket/commitment', $data);
    }

    public function checkin()
    {
        $commitmentModel = new CommitmentModel();
        $logModel = new CommitmentLogModel();
        $userModel = new UserModel();
        $userId = session()->get('id');

        $commitment = $commitmentModel
            ->where('user_id', $userId)
            ->where('status', 'Aktif')
            ->first();

        if (!$commitment) {
            return redirect()->to('/paket');
        }

        // Cek sudah check-in hari ini belum
        $exists = $logModel
            ->where('commitment_id', $commitment['id'])
            ->where('tanggal', date('Y-m-d'))
            ->first();

        if ($exists) {
            return redirect()->back()->with('error', 'Already checked-in today!');
        }

        // Simpan log
        $logModel->save([
            'commitment_id' => $commitment['id'],
            'tanggal'       => date('Y-m-d'),
            'status'        => 'Selesai',
        ]);

        // Update hari_selesai
        $hariSelesai = $commitment['hari_selesai'] + 1;
        $commitmentModel->update($commitment['id'], [
            'hari_selesai' => $hariSelesai,
        ]);

        // Tambah poin (+10 per check-in)
        $user = $userModel->find($userId);
        $userModel->update($userId, [
            'poin' => ($user['poin'] ?? 0) + 10,
        ]);

        // Cek apakah sudah selesai 30 hari
        $package = (new PackageModel())->find($commitment['package_id']);
        if ($hariSelesai >= $package['durasi_hari']) {
            $commitmentModel->update($commitment['id'], ['status' => 'Selesai']);
            // Bonus poin selesai: +100
            $userModel->update($userId, [
                'poin' => ($user['poin'] ?? 0) + 10 + 100,
            ]);
            session()->setFlashdata('success', '🎉 CONGRATS! You successfully completed the ' . $package['nama_paket'] . ' package! +100 bonus points!');
        } else {
            session()->setFlashdata('success', 'Check-in successful! +10 points 💪 (Day ' . $hariSelesai . '/' . $package['durasi_hari'] . ')');
        }

        // Update session poin
        session()->set('poin', ($user['poin'] ?? 0) + 10);

        return redirect()->to('/paket/commitment');
    }

    public function cancel()
    {
        $commitmentModel = new CommitmentModel();
        $userId = session()->get('id');

        $commitment = $commitmentModel
            ->where('user_id', $userId)
            ->where('status', 'Aktif')
            ->first();

        if ($commitment) {
            $commitmentModel->update($commitment['id'], ['status' => 'Gagal']);
            session()->setFlashdata('success', 'Package canceled.');
        }

        return redirect()->to('/paket');
    }
}
