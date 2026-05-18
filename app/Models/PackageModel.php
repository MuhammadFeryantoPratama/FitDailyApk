<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table = 'workout_packages';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_paket', 'deskripsi', 'tingkat', 'durasi_hari', 'emoji'];
}
