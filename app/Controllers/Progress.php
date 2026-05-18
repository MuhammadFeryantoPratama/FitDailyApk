<?php

namespace App\Controllers;

use App\Models\ProgressModel;

class Progress extends BaseController
{
    public function index()
    {
        $model = new ProgressModel();

        $data['progress'] = $model
            ->where('user_id', session()->get('id'))
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        return view('progress/index', $data);
    }

    public function store()
    {
        $model = new ProgressModel();

        $validation = \Config\Services::validation();

        $validation->setRules([
            'berat_badan' => 'required|numeric',
            'target'      => 'required|numeric',
            'tanggal'     => 'required|valid_date',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        $model->save([
            'user_id'     => session()->get('id'),
            'berat_badan' => $this->request->getPost('berat_badan'),
            'target'      => $this->request->getPost('target'),
            'catatan'     => $this->request->getPost('catatan'),
            'tanggal'     => $this->request->getPost('tanggal'),
        ]);

        session()->setFlashdata('success', 'Progress berhasil ditambahkan!');
        return redirect()->to('/progress');
    }

    public function delete($id)
    {
        $model = new ProgressModel();

        // Make sure user only deletes their own progress
        $progress = $model->where('user_id', session()->get('id'))->find($id);
        if ($progress) {
            $model->delete($id);
            session()->setFlashdata('success', 'Progress berhasil dihapus.');
        }

        return redirect()->to('/progress');
    }
}
