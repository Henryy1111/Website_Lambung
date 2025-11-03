<?php

namespace App\Models;

use CodeIgniter\Model;

class RuleModel extends Model
{
    protected $table            = 'rule';
    protected $primaryKey       = 'id_rule';
    protected $allowedFields    = ['id_penyakit'];
    protected $returnType       = 'array';

    public function getAllWithPenyakit()
    {
        return $this->select('rule.*, penyakit.nama_penyakit, penyakit.kode_penyakit')
                    ->join('penyakit', 'penyakit.id_penyakit = rule.id_penyakit')
                    ->orderBy('id_rule', 'ASC')
                    ->findAll();
    }

    public function getById($id)
    {
        return $this->select('rule.*, penyakit.nama_penyakit, penyakit.kode_penyakit')
                    ->join('penyakit', 'penyakit.id_penyakit = rule.id_penyakit')
                    ->where('rule.id_rule', $id)
                    ->first();
    }
}