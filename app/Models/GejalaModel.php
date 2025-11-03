<?php

namespace App\Models;
use CodeIgniter\Model;

class GejalaModel extends Model
{
    protected $table      = 'gejala';
    protected $primaryKey = 'id_gejala';

    protected $allowedFields = ['kode_gejala', 'deskripsi_gejala'];
}