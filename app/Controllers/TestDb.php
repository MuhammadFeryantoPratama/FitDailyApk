<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class TestDb extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        $workouts = $db->query("SELECT * FROM workouts")->getResultArray();
        $users = $db->query("SELECT * FROM users")->getResultArray();
        
        echo "<pre>";
        echo "USERS:\n";
        print_r($users);
        echo "\n\nWORKOUTS:\n";
        print_r($workouts);
        echo "</pre>";
    }
}
