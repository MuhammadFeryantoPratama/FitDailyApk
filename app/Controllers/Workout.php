<?php

namespace App\Controllers;

use App\Models\WorkoutModel;
use App\Models\WorkoutHistoryModel;

class Workout extends BaseController
{
    public function index()
    {
        $model = new WorkoutModel();

        $data['workouts'] = $model
            ->where('user_id', session()->get('id'))
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        return view('workout/index', $data);
    }

    public function create()
    {
        return view('workout/create');
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'nama_latihan' => 'required|min_length[2]',
            'kategori'     => 'required',
            'durasi'       => 'required|numeric|greater_than[0]',
            'tanggal'      => 'required|valid_date',
            'status'       => 'required|in_list[Pending,Selesai]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', 'Invalid data. Please ensure all fields are filled.');
        }

        $model = new WorkoutModel();

        $model->save([
            'user_id' => session()->get('id'),
            'nama_latihan' => $this->request->getPost('nama_latihan'),
            'kategori' => $this->request->getPost('kategori'),
            'durasi' => $this->request->getPost('durasi'),
            'tanggal' => $this->request->getPost('tanggal'),
            'status' => $this->request->getPost('status')
        ]);

        session()->setFlashdata('success', 'Workout added successfully!');
        return redirect()->to('/workout');
    }

    public function edit($id)
    {
        $model = new WorkoutModel();

        $data['workout'] = $model
            ->where('user_id', session()->get('id'))
            ->find($id);

        if (!$data['workout']) {
            return redirect()->to('/workout');
        }

        return view('workout/edit', $data);
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'nama_latihan' => 'required|min_length[2]',
            'kategori'     => 'required',
            'durasi'       => 'required|numeric|greater_than[0]',
            'tanggal'      => 'required|valid_date',
            'status'       => 'required|in_list[Pending,Selesai]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', 'Invalid data.');
        }

        $model = new WorkoutModel();

        $model->update($id, [
            'nama_latihan' => $this->request->getPost('nama_latihan'),
            'kategori' => $this->request->getPost('kategori'),
            'durasi' => $this->request->getPost('durasi'),
            'tanggal' => $this->request->getPost('tanggal'),
            'status' => $this->request->getPost('status')
        ]);

        session()->setFlashdata('success', 'Workout updated successfully!');
        return redirect()->to('/workout');
    }

    public function delete($id)
    {
        $model = new WorkoutModel();

        // Only delete if it belongs to the user
        $workout = $model->where('user_id', session()->get('id'))->find($id);
        if ($workout) {
            $model->delete($id);
            session()->setFlashdata('success', 'Workout deleted successfully.');
        }

        return redirect()->to('/workout');
    }

    public function resetAll()
    {
        $model = new WorkoutModel();
        $historyModel = new WorkoutHistoryModel();
        $userId = session()->get('id');

        // Get all completed workouts for this user
        $completedWorkouts = $model
            ->where('user_id', $userId)
            ->where('status', 'Selesai')
            ->findAll();

        if (empty($completedWorkouts)) {
            session()->setFlashdata('error', 'No completed workouts found.');
            return redirect()->to('/workout');
        }

        // Ensure workout_history table exists
        $db = \Config\Database::connect();
        $forge = \Config\Database::forge();
        if (!$db->tableExists('workout_history')) {
            $forge->addField([
                'id' => ['type' => 'INT', 'auto_increment' => true],
                'user_id' => ['type' => 'INT'],
                'workout_id' => ['type' => 'INT'],
                'nama_latihan' => ['type' => 'VARCHAR', 'constraint' => 100],
                'kategori' => ['type' => 'VARCHAR', 'constraint' => 50],
                'durasi' => ['type' => 'INT'],
                'tanggal' => ['type' => 'DATE'],
                'completed_at' => ['type' => 'TIMESTAMP', 'null' => true],
            ]);
            $forge->addPrimaryKey('id');
            $forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
            $forge->createTable('workout_history', true);
        }

        // Save each completed workout to history, then delete from list
        $count = 0;
        foreach ($completedWorkouts as $workout) {
            $historyModel->save([
                'user_id'       => $workout['user_id'],
                'workout_id'    => $workout['id'],
                'nama_latihan'  => $workout['nama_latihan'],
                'kategori'      => $workout['kategori'],
                'durasi'        => $workout['durasi'],
                'tanggal'       => $workout['tanggal'],
                'completed_at'  => date('Y-m-d H:i:s'),
            ]);

            $model->delete($workout['id']);
            $count++;
        }

        session()->setFlashdata('success', "$count workout(s) successfully reset! Completed data has been saved to history.");
        return redirect()->to('/workout');
    }
}