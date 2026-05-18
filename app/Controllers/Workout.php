<?php

namespace App\Controllers;

use App\Models\WorkoutModel;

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
            return redirect()->back()->with('error', 'Data tidak valid. Pastikan semua field terisi.');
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

        session()->setFlashdata('success', 'Workout berhasil ditambahkan!');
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
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $model = new WorkoutModel();

        $model->update($id, [
            'nama_latihan' => $this->request->getPost('nama_latihan'),
            'kategori' => $this->request->getPost('kategori'),
            'durasi' => $this->request->getPost('durasi'),
            'tanggal' => $this->request->getPost('tanggal'),
            'status' => $this->request->getPost('status')
        ]);

        session()->setFlashdata('success', 'Workout berhasil diupdate!');
        return redirect()->to('/workout');
    }

    public function delete($id)
    {
        $model = new WorkoutModel();

        // Only delete if it belongs to the user
        $workout = $model->where('user_id', session()->get('id'))->find($id);
        if ($workout) {
            $model->delete($id);
            session()->setFlashdata('success', 'Workout berhasil dihapus.');
        }

        return redirect()->to('/workout');
    }
}