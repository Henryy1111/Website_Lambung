<?php

namespace App\Models;
use CodeIgniter\Model;

class KonsultasiModel extends Model
{
    protected $table = 'konsultasi';
    protected $primaryKey = 'id_konsultasi';

    // Hapus 'hasil_diagnosis' dari allowedFields
    protected $allowedFields = [
        'id_pengguna', 'id_penyakit', 'tanggal_konsultasi', 'CF_total'
    ];

    // Method untuk mengambil data konsultasi dengan join ke pengguna dan penyakit
    public function getKonsultasiRelasi()
    {
        return $this->select('konsultasi.*, pengguna.nama_pengguna, penyakit.nama_penyakit')
                    ->join('pengguna', 'pengguna.id_pengguna = konsultasi.id_pengguna')
                    ->join('penyakit', 'penyakit.id_penyakit = konsultasi.id_penyakit')
                    ->orderBy('tanggal_konsultasi', 'DESC')
                    ->findAll();
    }

    // Method untuk menghitung jumlah konsultasi per penyakit
    public function getCountByPenyakit()
    {
        return $this->select('penyakit.nama_penyakit, COUNT(konsultasi.id_konsultasi) as jumlah')
                    ->join('penyakit', 'penyakit.id_penyakit = konsultasi.id_penyakit')
                    ->groupBy('konsultasi.id_penyakit')
                    ->orderBy('jumlah', 'DESC')
                    ->findAll();
    }
}