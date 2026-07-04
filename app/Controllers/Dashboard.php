<?php

namespace App\Controllers;

use App\Models\WorkoutModel;
use App\Models\ProgressModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (session()->get('email') === 'adminfitdaily@gmail.com') {
            return redirect()->to('/admin/users');
        }

        $workoutModel = new WorkoutModel();
        $progressModel = new ProgressModel();
        $db = \Config\Database::connect();

        $userId = session()->get('id');

        // Check if workout_history table exists
        $hasHistory = $db->tableExists('workout_history');

        // --- Stats from active workouts ---
        $data['totalWorkout'] = $workoutModel
            ->where('user_id', $userId)
            ->countAllResults();

        $data['completedWorkout'] = $workoutModel
            ->where('user_id', $userId)
            ->where('status', 'Selesai')
            ->countAllResults();

        $data['pendingWorkout'] = $workoutModel
            ->where('user_id', $userId)
            ->where('status', 'Pending')
            ->countAllResults();

        // Total durasi workout (menit) from active workouts
        $builder = $workoutModel->builder();
        $builder->selectSum('durasi');
        $builder->where('user_id', $userId);
        $result = $builder->get()->getRowArray();
        $data['totalDurasi'] = (int)($result['durasi'] ?? 0);

        // --- Add stats from workout_history ---
        if ($hasHistory) {
            $historyCount = $db->table('workout_history')
                ->where('user_id', $userId)
                ->countAllResults();
            $data['totalWorkout'] += $historyCount;
            $data['completedWorkout'] += $historyCount;

            $historyDurasi = $db->table('workout_history')
                ->selectSum('durasi')
                ->where('user_id', $userId)
                ->get()->getRowArray();
            $data['totalDurasi'] += (int)($historyDurasi['durasi'] ?? 0);
        }

        // --- Recent Workouts: merge active + history ---
        $activeRecent = $workoutModel
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'DESC')
            ->findAll(5);

        if ($hasHistory) {
            $historyRecent = $db->table('workout_history')
                ->where('user_id', $userId)
                ->orderBy('tanggal', 'DESC')
                ->limit(5)
                ->get()->getResultArray();

            // Add status field to history items
            foreach ($historyRecent as &$h) {
                $h['status'] = 'Selesai';
            }

            // Merge and sort by tanggal DESC, take top 5
            $merged = array_merge($activeRecent, $historyRecent);
            usort($merged, fn($a, $b) => strtotime($b['tanggal']) - strtotime($a['tanggal']));
            $data['recentWorkouts'] = array_slice($merged, 0, 5);
        } else {
            $data['recentWorkouts'] = $activeRecent;
        }

        $data['progress'] = $progressModel
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        $data['latestProgress'] = $progressModel
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'DESC')
            ->first();

        // Tambahkan durasi dari Paket (commitment_logs)
        $db = \Config\Database::connect();
        if ($db->tableExists('commitment_logs') && $db->tableExists('user_commitments') && $db->tableExists('package_days')) {
            $cLogs = $db->table('commitment_logs')
                ->select('commitment_logs.tanggal, user_commitments.package_id')
                ->join('user_commitments', 'user_commitments.id = commitment_logs.commitment_id')
                ->where('user_commitments.user_id', $userId)
                ->where('commitment_logs.status', 'Selesai')
                ->get()
                ->getResultArray();
                
            $dayNames = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            $pkgDurations = [];
            $totalDurasiPaket = 0;
            
            foreach ($cLogs as $log) {
                $pkgId = $log['package_id'];
                $hari = $dayNames[date('w', strtotime($log['tanggal']))];
                
                if (!isset($pkgDurations[$pkgId][$hari])) {
                    $pd = $db->table('package_days')
                             ->select('durasi_menit')
                             ->where('package_id', $pkgId)
                             ->where('hari', $hari)
                             ->get()
                             ->getRowArray();
                    $pkgDurations[$pkgId][$hari] = $pd ? (int)$pd['durasi_menit'] : 0;
                }
                $totalDurasiPaket += $pkgDurations[$pkgId][$hari];
            }
            $data['totalDurasi'] += $totalDurasiPaket;
        }

        // Today's Diet Summary
        // Check if food_logs table exists to avoid errors on clean setups
        $tableExists = $db->tableExists('food_logs');
        $data['todayProtein'] = 0;
        $data['todayKalori'] = 0;
        if ($tableExists) {
            $dietBuilder = $db->table('food_logs');
            $dietBuilder->selectSum('protein');
            $dietBuilder->selectSum('kalori');
            $dietBuilder->where('user_id', $userId);
            $dietBuilder->where('tanggal', date('Y-m-d'));
            $dietRow = $dietBuilder->get()->getRowArray();
            $data['todayProtein'] = $dietRow['protein'] ?? 0;
            $data['todayKalori'] = $dietRow['kalori'] ?? 0;
        }

        return view('dashboard/index', $data);
    }
}