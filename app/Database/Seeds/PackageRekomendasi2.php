<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PackageRekomendasi2 extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Insert package
        $packageData = [
            'nama_paket'  => 'Home Builder',
            'deskripsi'   => 'Program latihan harian intensif 100% tanpa alat. Sangat cocok melatih kekuatan, otot dada, bahu, punggung, abs, cardio, dan ketahanan tubuh di mana saja.',
            'tingkat'     => 'Rekomendasi',
            'durasi_hari' => 30,
            'emoji'       => '🏠',
        ];
        
        $db->table('workout_packages')->insert($packageData);
        $packageId = $db->insertID();

        // 2. Insert days and exercises
        
        // SENIN: DADA + BAHU
        $db->table('package_days')->insert([
            'package_id'   => $packageId,
            'hari'         => 'Senin',
            'judul'        => 'DADA + BAHU',
            'deskripsi'    => 'Melatih kekuatan otot dada, lengan, dan bahu menggunakan berat badan sendiri.',
            'durasi_menit' => 45,
            'is_rest'      => 0
        ]);
        $dayId = $db->insertID();
        $exercises = [
            ['nama_latihan' => 'Push up', 'sets_reps' => '4x15', 'kategori' => 'Utama', 'urutan' => 1],
            ['nama_latihan' => 'Wide push up', 'sets_reps' => '4x12', 'kategori' => 'Utama', 'urutan' => 2],
            ['nama_latihan' => 'Decline push up (kaki di kursi/kasur)', 'sets_reps' => '4x12', 'kategori' => 'Utama', 'urutan' => 3],
            ['nama_latihan' => 'Pike push up', 'sets_reps' => '4x10', 'kategori' => 'Utama', 'urutan' => 4],
            ['nama_latihan' => 'Diamond push up', 'sets_reps' => '3x10', 'kategori' => 'Utama', 'urutan' => 5],
            ['nama_latihan' => 'Plank', 'sets_reps' => '3x1 menit', 'kategori' => 'Abs', 'urutan' => 6],
        ];
        $db->table('package_exercises')->insertBatch(array_map(fn($ex) => array_merge($ex, ['day_id' => $dayId]), $exercises));

        // SELASA: PUNGGUNG RUMAHAN
        $db->table('package_days')->insert([
            'package_id'   => $packageId,
            'hari'         => 'Selasa',
            'judul'        => 'PUNGGUNG RUMAHAN',
            'deskripsi'    => 'Punggung paling susah tanpa alat. Jika memungkinkan, disarankan membeli: resistance band ATAU pull up bar murah agar hasil lebih optimal.',
            'durasi_menit' => 40,
            'is_rest'      => 0
        ]);
        $dayId = $db->insertID();
        $exercises = [
            ['nama_latihan' => 'Superman', 'sets_reps' => '4x20', 'kategori' => 'Utama', 'urutan' => 1],
            ['nama_latihan' => 'Reverse snow angel', 'sets_reps' => '4x15', 'kategori' => 'Utama', 'urutan' => 2],
            ['nama_latihan' => 'Towel row (tarik handuk)', 'sets_reps' => '4x15', 'kategori' => 'Utama', 'urutan' => 3],
            ['nama_latihan' => 'Backpack row pakai tas sekolah', 'sets_reps' => '4x15', 'kategori' => 'Utama', 'urutan' => 4],
            ['nama_latihan' => 'Door row (pakai pintu kuat)', 'sets_reps' => '4x12', 'kategori' => 'Utama', 'urutan' => 5],
            ['nama_latihan' => 'Dead hang (kalau ada tempat gantung)', 'sets_reps' => 'Secukupnya', 'kategori' => 'Utama', 'urutan' => 6],
        ];
        $db->table('package_exercises')->insertBatch(array_map(fn($ex) => array_merge($ex, ['day_id' => $dayId]), $exercises));

        // RABU: CARDIO + ABS
        $db->table('package_days')->insert([
            'package_id'   => $packageId,
            'hari'         => 'Rabu',
            'judul'        => 'CARDIO + ABS',
            'deskripsi'    => 'Kombinasi cardio pembakar lemak tinggi dan latihan penguatan otot perut (core).',
            'durasi_menit' => 50,
            'is_rest'      => 0
        ]);
        $dayId = $db->insertID();
        $exercises = [
            ['nama_latihan' => 'Jumping jack', 'sets_reps' => '3x1 menit', 'kategori' => 'Cardio', 'urutan' => 1],
            ['nama_latihan' => 'High knees', 'sets_reps' => '3x45 detik', 'kategori' => 'Cardio', 'urutan' => 2],
            ['nama_latihan' => 'Burpee', 'sets_reps' => '3x12', 'kategori' => 'Cardio', 'urutan' => 3],
            ['nama_latihan' => 'Mountain climber', 'sets_reps' => '3x45 detik', 'kategori' => 'Cardio', 'urutan' => 4],
            ['nama_latihan' => 'Leg raise', 'sets_reps' => '4x15', 'kategori' => 'Abs', 'urutan' => 5],
            ['nama_latihan' => 'Crunch', 'sets_reps' => '4x20', 'kategori' => 'Abs', 'urutan' => 6],
            ['nama_latihan' => 'Bicycle crunch', 'sets_reps' => '4x20', 'kategori' => 'Abs', 'urutan' => 7],
            ['nama_latihan' => 'Russian twist', 'sets_reps' => '4x20', 'kategori' => 'Abs', 'urutan' => 8],
            ['nama_latihan' => 'Plank', 'sets_reps' => '3x1 menit', 'kategori' => 'Abs', 'urutan' => 9],
        ];
        $db->table('package_exercises')->insertBatch(array_map(fn($ex) => array_merge($ex, ['day_id' => $dayId]), $exercises));

        // KAMIS: DADA + BAHU
        $db->table('package_days')->insert([
            'package_id'   => $packageId,
            'hari'         => 'Kamis',
            'judul'        => 'DADA + BAHU',
            'deskripsi'    => 'Variasi push up tingkat lanjut untuk tantangan otot dada dan stabilitas bahu.',
            'durasi_menit' => 40,
            'is_rest'      => 0
        ]);
        $dayId = $db->insertID();
        $exercises = [
            ['nama_latihan' => 'Archer push up', 'sets_reps' => '4x8', 'kategori' => 'Utama', 'urutan' => 1],
            ['nama_latihan' => 'Pseudo push up', 'sets_reps' => '4x10', 'kategori' => 'Utama', 'urutan' => 2],
            ['nama_latihan' => 'Pike push up', 'sets_reps' => '4x12', 'kategori' => 'Utama', 'urutan' => 3],
            ['nama_latihan' => 'Diamond push up', 'sets_reps' => '4x12', 'kategori' => 'Utama', 'urutan' => 4],
            ['nama_latihan' => 'Slow push up', 'sets_reps' => '3x10', 'kategori' => 'Utama', 'urutan' => 5],
        ];
        $db->table('package_exercises')->insertBatch(array_map(fn($ex) => array_merge($ex, ['day_id' => $dayId]), $exercises));

        // JUMAT: FULL BODY
        $db->table('package_days')->insert([
            'package_id'   => $packageId,
            'hari'         => 'Jumat',
            'judul'        => 'FULL BODY',
            'deskripsi'    => 'Latihan seluruh tubuh berintensitas tinggi. Ulangi gerakan di bawah ini selama 4–5 ronde.',
            'durasi_menit' => 45,
            'is_rest'      => 0
        ]);
        $dayId = $db->insertID();
        $exercises = [
            ['nama_latihan' => 'Push up', 'sets_reps' => '20 reps', 'kategori' => 'Utama', 'urutan' => 1],
            ['nama_latihan' => 'Squat', 'sets_reps' => '25 reps', 'kategori' => 'Utama', 'urutan' => 2],
            ['nama_latihan' => 'Burpee', 'sets_reps' => '10 reps', 'kategori' => 'Utama', 'urutan' => 3],
            ['nama_latihan' => 'Mountain climber', 'sets_reps' => '30 detik', 'kategori' => 'Cardio', 'urutan' => 4],
            ['nama_latihan' => 'Plank', 'sets_reps' => '1 menit', 'kategori' => 'Abs', 'urutan' => 5],
        ];
        $db->table('package_exercises')->insertBatch(array_map(fn($ex) => array_merge($ex, ['day_id' => $dayId]), $exercises));

        // SABTU: ABS + CARDIO
        $db->table('package_days')->insert([
            'package_id'   => $packageId,
            'hari'         => 'Sabtu',
            'judul'        => 'ABS + CARDIO',
            'deskripsi'    => 'Fokus pembakaran lemak dengan skipping, jogging, dan HIIT di rumah, ditambah penguatan otot perut.',
            'durasi_menit' => 55,
            'is_rest'      => 0
        ]);
        $dayId = $db->insertID();
        $exercises = [
            ['nama_latihan' => 'Skipping bayangan', 'sets_reps' => '3x1 menit', 'kategori' => 'Cardio', 'urutan' => 1],
            ['nama_latihan' => 'Jogging', 'sets_reps' => '20-30 menit', 'kategori' => 'Cardio', 'urutan' => 2],
            ['nama_latihan' => 'HIIT rumah', 'sets_reps' => '15 menit', 'kategori' => 'HIIT', 'urutan' => 3],
            ['nama_latihan' => 'Plank', 'sets_reps' => '3x1 menit', 'kategori' => 'Abs', 'urutan' => 4],
            ['nama_latihan' => 'Leg raise', 'sets_reps' => '4x15', 'kategori' => 'Abs', 'urutan' => 5],
            ['nama_latihan' => 'Hollow hold', 'sets_reps' => '3x30 detik', 'kategori' => 'Abs', 'urutan' => 6],
        ];
        $db->table('package_exercises')->insertBatch(array_map(fn($ex) => array_merge($ex, ['day_id' => $dayId]), $exercises));

        // MINGGU: REST
        $db->table('package_days')->insert([
            'package_id'   => $packageId,
            'hari'         => 'Minggu',
            'judul'        => 'REST DAY 😴',
            'deskripsi'    => 'Istirahat total. Biarkan otot recovery. Boleh jalan santai atau stretching ringan.',
            'durasi_menit' => 0,
            'is_rest'      => 1
        ]);
    }
}
