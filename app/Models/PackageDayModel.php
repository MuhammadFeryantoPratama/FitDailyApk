<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageDayModel extends Model
{
    protected $table = 'package_days';
    protected $primaryKey = 'id';
    protected $allowedFields = ['package_id', 'hari', 'judul', 'deskripsi', 'durasi_menit', 'is_rest'];
}
