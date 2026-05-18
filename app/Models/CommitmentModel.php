<?php

namespace App\Models;

use CodeIgniter\Model;

class CommitmentModel extends Model
{
    protected $table = 'user_commitments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'package_id', 'tanggal_mulai', 'tanggal_selesai', 'status', 'hari_selesai'];
}
