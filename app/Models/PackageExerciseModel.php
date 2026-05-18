<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageExerciseModel extends Model
{
    protected $table = 'package_exercises';
    protected $primaryKey = 'id';
    protected $allowedFields = ['day_id', 'nama_latihan', 'sets_reps', 'kategori', 'urutan'];
}
