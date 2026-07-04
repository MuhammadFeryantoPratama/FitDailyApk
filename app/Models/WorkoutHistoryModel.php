<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkoutHistoryModel extends Model
{
    protected $table = 'workout_history';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'workout_id',
        'nama_latihan',
        'kategori',
        'durasi',
        'tanggal',
        'completed_at'
    ];
}
