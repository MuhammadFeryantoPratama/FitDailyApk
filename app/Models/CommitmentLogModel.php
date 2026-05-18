<?php

namespace App\Models;

use CodeIgniter\Model;

class CommitmentLogModel extends Model
{
    protected $table = 'commitment_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['commitment_id', 'tanggal', 'status'];
}
