<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class TestDb extends Controller
{
    public function index()
    {
        try {
            $db = \Config\Database::connect();
            if ($db->connID) {
                echo "Koneksi database berhasil!";
            } else {
                echo "Koneksi database gagal!";
            }
        } catch (\Exception $e) {
            // Tampilkan pesan error detail
            echo "Error koneksi database: " . $e->getMessage();
        }
    }
}