<?php

namespace App\Controllers;

use App\Models\KonsultasiModel;
use CodeIgniter\Controller;

class Konsultasi extends BaseController
{
    public function index()
    {
        // Cek role
        if (!in_array(session()->get('role'), ['admin', 'dokter'])) {
            return redirect()->to('/')->with('error', 'Akses ditolak');
        }

        $model = new KonsultasiModel();

        // Ambil daftar tahun
        $tahunList = $model->select('YEAR(tanggal_konsultasi) as tahun')
                           ->groupBy('tahun')
                           ->orderBy('tahun', 'DESC')
                           ->findAll();

        $tahunAktif = $this->request->getGet('tahun') ?? date('Y');

        // Ambil data konsultasi untuk tabel
        $data['konsultasi'] = $model->getKonsultasiRelasi();

        // Total konsultasi pada tahun terpilih
        $totalKonsultasi = $model->where('YEAR(tanggal_konsultasi)', $tahunAktif)->countAllResults();

        // Ambil data jumlah konsultasi per penyakit
        $dataPenyakit = $model->select('penyakit.nama_penyakit, COUNT(*) as jumlah')
                              ->join('penyakit', 'penyakit.id_penyakit = konsultasi.id_penyakit')
                              ->where('YEAR(tanggal_konsultasi)', $tahunAktif)
                              ->groupBy('konsultasi.id_penyakit')
                              ->findAll();

        // Ubah ke persentase
        $labels = [];
        $values = [];
        foreach ($dataPenyakit as $row) {
            $labels[] = $row['nama_penyakit'];
            $persentase = ($totalKonsultasi > 0) ? ($row['jumlah'] / $totalKonsultasi) * 100 : 0;
            $values[] = round($persentase, 2);
        }

        // Kirim ke view
        $data['labels'] = json_encode($labels);
        $data['values'] = json_encode($values);
        $data['tahunList'] = $tahunList;
        $data['tahunAktif'] = $tahunAktif;

        return view('konsultasi/index', $data);
    }

    public function hapus($id)
    {
        if (!in_array(session()->get('role'), ['admin', 'dokter'])) {
            return redirect()->to('/konsultasi')->with('error', 'Akses ditolak');
        }

        $detailModel = new \App\Models\DetailKonsultasiModel();
        $detailModel->where('id_konsultasi', $id)->delete();

        $konsultasiModel = new \App\Models\KonsultasiModel();
        $konsultasiModel->delete($id);

        return redirect()->to('/konsultasi')->with('success', 'Data konsultasi berhasil dihapus.');
    }
}