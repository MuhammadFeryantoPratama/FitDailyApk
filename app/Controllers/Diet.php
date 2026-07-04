<?php

namespace App\Controllers;

use App\Models\FoodLogModel;

class Diet extends BaseController
{
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Auto check & create database table if it doesn't exist
        $db = \Config\Database::connect();
        $db->query("CREATE TABLE IF NOT EXISTS food_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            nama_makanan VARCHAR(100) NOT NULL,
            kategori VARCHAR(50) NOT NULL,
            protein DECIMAL(5,1) NOT NULL,
            kalori INT NOT NULL,
            tanggal DATE NOT NULL,
            waktu_makan ENUM('Sarapan', 'Makan Siang', 'Makan Malam', 'Cemilan') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function index()
    {
        $model = new FoodLogModel();
        $userId = session()->get('id');
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        // Fetch logs for specific date
        $logs = $model->where('user_id', $userId)
                      ->where('tanggal', $tanggal)
                      ->findAll();

        // Group logs by meal times
        $data['groupedLogs'] = [
            'Sarapan' => [],
            'Makan Siang' => [],
            'Makan Malam' => [],
            'Cemilan' => []
        ];

        $data['totalProtein'] = 0;
        $data['totalKalori'] = 0;

        foreach ($logs as $log) {
            $data['groupedLogs'][$log['waktu_makan']][] = $log;
            $data['totalProtein'] += $log['protein'];
            $data['totalKalori'] += $log['kalori'];
        }

        // Target (standard average targets for fitness training)
        $data['targetProtein'] = 120; // 120 grams
        $data['targetKalori'] = 2000; // 2000 kcal

        // Target progress percentages
        $data['proteinPct'] = min(100, round(($data['totalProtein'] / $data['targetProtein']) * 100));
        $data['kaloriPct'] = min(100, round(($data['totalKalori'] / $data['targetKalori']) * 100));

        $data['tanggal'] = $tanggal;

        // Curated high-protein food recommendations
        $data['recommendations'] = [
            [
                'nama' => 'Grilled Chicken Breast',
                'protein' => 31.0,
                'kalori' => 165,
                'kategori' => 'Protein Tinggi',
                'porsi' => '100 grams',
                'emoji' => '🍗'
            ],
            [
                'nama' => 'Boiled Egg',
                'protein' => 13.0,
                'kalori' => 155,
                'kategori' => 'Protein Tinggi',
                'porsi' => '2 eggs (100g)',
                'emoji' => '🥚'
            ],
            [
                'nama' => 'Grilled Tempeh',
                'protein' => 19.0,
                'kalori' => 193,
                'kategori' => 'Protein Tinggi',
                'porsi' => '100 grams',
                'emoji' => '🧈'
            ],
            [
                'nama' => 'Grilled Salmon',
                'protein' => 22.0,
                'kalori' => 206,
                'kategori' => 'Protein Tinggi',
                'porsi' => '100 grams',
                'emoji' => '🐟'
            ],
            [
                'nama' => 'Greek Yogurt',
                'protein' => 10.0,
                'kalori' => 59,
                'kategori' => 'Protein Tinggi',
                'porsi' => '100 grams',
                'emoji' => '🍧'
            ],
            [
                'nama' => 'Lean Beef',
                'protein' => 26.0,
                'kalori' => 250,
                'kategori' => 'Protein Tinggi',
                'porsi' => '100 grams',
                'emoji' => '🥩'
            ],
            [
                'nama' => 'Steamed Tofu',
                'protein' => 8.0,
                'kalori' => 76,
                'kategori' => 'Protein Tinggi',
                'porsi' => '100 grams',
                'emoji' => '⬜'
            ],
            [
                'nama' => 'Whey Protein Shake',
                'protein' => 24.0,
                'kalori' => 120,
                'kategori' => 'Protein Tinggi',
                'porsi' => '1 scoop (30g)',
                'emoji' => '🥛'
            ]
        ];

        return view('diet/index', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'nama_makanan' => 'required|min_length[2]',
            'kategori'     => 'required',
            'protein'      => 'required|numeric|greater_than_equal_to[0]',
            'kalori'       => 'required|numeric|greater_than_equal_to[0]',
            'tanggal'      => 'required|valid_date',
            'waktu_makan'  => 'required|in_list[Sarapan,Makan Siang,Makan Malam,Cemilan]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', 'Invalid data. Please complete the form.');
        }

        $model = new FoodLogModel();

        $model->save([
            'user_id' => session()->get('id'),
            'nama_makanan' => $this->request->getPost('nama_makanan'),
            'kategori' => $this->request->getPost('kategori'),
            'protein' => $this->request->getPost('protein'),
            'kalori' => $this->request->getPost('kalori'),
            'tanggal' => $this->request->getPost('tanggal'),
            'waktu_makan' => $this->request->getPost('waktu_makan')
        ]);

        session()->setFlashdata('success', 'Food logged successfully!');
        return redirect()->to('/diet?tanggal=' . $this->request->getPost('tanggal'));
    }

    public function delete($id)
    {
        $model = new FoodLogModel();
        $userId = session()->get('id');

        $log = $model->where('user_id', $userId)->find($id);

        if ($log) {
            $model->delete($id);
            session()->setFlashdata('success', 'Food log deleted successfully.');
            return redirect()->to('/diet?tanggal=' . $log['tanggal']);
        }

        return redirect()->to('/diet');
    }
}
