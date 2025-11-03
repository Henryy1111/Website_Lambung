<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailKonsultasiModel extends Model
{
    protected $table = 'detail_konsultasi';
    protected $primaryKey = 'id_detail';
    protected $allowedFields = ['id_konsultasi', 'id_gejala', 'nilaiCF_pengguna'];

    public function getAllDetail()
    {
        return $this->db->table('detail_konsultasi')
            ->select('detail_konsultasi.*, gejala.deskripsi_gejala')
            ->join('gejala', 'gejala.id_gejala = detail_konsultasi.id_gejala')
            ->get()
            ->getResultArray();
    }

    public function getByKonsultasi($id_konsultasi)
    {
        return $this->db->table('detail_konsultasi')
            ->select('detail_konsultasi.*, gejala.deskripsi_gejala')
            ->join('gejala', 'gejala.id_gejala = detail_konsultasi.id_gejala')
            ->where('detail_konsultasi.id_konsultasi', $id_konsultasi)
            ->get()
            ->getResultArray();
    }
}