<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgressModel extends Model
{
    protected $table = 'progress';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'berat_badan',
        'target',
        'catatan',
        'tanggal'
    ];
}