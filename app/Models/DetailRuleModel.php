<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailRuleModel extends Model
{
    protected $table = 'detail_rule';
    protected $primaryKey = 'id_detail_rule';
    protected $allowedFields = ['id_rule', 'id_gejala', 'id_bobotCF'];
}
