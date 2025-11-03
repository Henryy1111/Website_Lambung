<?php

namespace App\Models;
use CodeIgniter\Model;

class BobotcfModel extends Model
{
    protected $table      = 'bobotcf';
    protected $primaryKey = 'id_bobotCF';

    protected $allowedFields = ['bobotCF', 'nilaiCF'];
}