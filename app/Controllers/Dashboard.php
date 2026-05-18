<?php

namespace App\Controllers;

use App\Models\WorkoutModel;
use App\Models\ProgressModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $workoutModel = new WorkoutModel();
        $progressModel = new ProgressModel();

        $userId = session()->get('id');

        $data['totalWorkout'] = $workoutModel
            ->where('user_id', $userId)
            ->countAllResults(false);

        $data['completedWorkout'] = $workoutModel
            ->where('user_id', $userId)
            ->where('status', 'Selesai')
            ->countAllResults(false);

        $data['pendingWorkout'] = $workoutModel
            ->where('user_id', $userId)
            ->where('status', 'Pending')
            ->countAllResults(false);

        $data['recentWorkouts'] = $workoutModel
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'DESC')
            ->findAll(5);

        $data['progress'] = $progressModel
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        $data['latestProgress'] = $progressModel
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'DESC')
            ->first();

        // Total durasi workout (menit)
        $builder = $workoutModel->builder();
        $builder->selectSum('durasi');
        $builder->where('user_id', $userId);
        $result = $builder->get()->getRowArray();
        $data['totalDurasi'] = $result['durasi'] ?? 0;

        return view('dashboard/index', $data);
    }
}