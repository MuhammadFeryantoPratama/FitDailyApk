<?php

namespace App\Models;

use CodeIgniter\Model;

class FoodLogModel extends Model
{
    protected $table = 'food_logs';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'nama_makanan',
        'kategori',
        'protein',
        'kalori',
        'tanggal',
        'waktu_makan'
    ];
}
