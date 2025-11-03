<?php

namespace App\Controllers;

use Dompdf\Dompdf;
use App\Models\KonsultasiModel;
use App\Models\PenyakitModel;
use App\Models\DetailKonsultasiModel;
use App\Models\PenggunaModel;
use App\Models\GejalaModel;

class HasilKonsultasi extends BaseController
{
    public function pdf($id_konsultasi)
    {
        // Load semua model yang dibutuhkan
        $konsultasiModel = new KonsultasiModel();
        $penyakitModel = new PenyakitModel();
        $detailModel = new DetailKonsultasiModel();
        $penggunaModel = new PenggunaModel();
        $gejalaModel = new GejalaModel();

        // Ambil data utama konsultasi
        $konsultasi = $konsultasiModel->find($id_konsultasi);
        if (!$konsultasi) {
            return redirect()->back()->with('error', 'Data konsultasi tidak ditemukan.');
        }

        // Ambil data pengguna
        $pengguna = $penggunaModel->find($konsultasi['id_pengguna']);
        $nama_pengguna = $pengguna['nama_pengguna'] ?? 'Tidak Diketahui';

        // Ambil data penyakit
        $penyakit = $penyakitModel->find($konsultasi['id_penyakit']);
        if (!$penyakit) {
            $penyakit = ['nama_penyakit' => 'Tidak Diketahui'];
        }

        // Ambil semua gejala yang tersedia
        $gejalaList = $gejalaModel->findAll();
        $gejalaAssoc = [];
        foreach ($gejalaList as $g) {
            $gejalaAssoc[$g['id_gejala']] = $g['deskripsi_gejala'];
        }

        // Ambil detail konsultasi berdasarkan id_konsultasi
        $detail = $detailModel->where('id_konsultasi', $id_konsultasi)->findAll();

        // Siapkan data ke view
        $data = [
            'konsultasi' => $konsultasi,
            'penyakit' => $penyakit,
            'detail' => $detail,
            'gejala' => $gejalaAssoc,
            'nama_pengguna' => $nama_pengguna,
        ];

        // Render HTML dari view
        $html = view('pasien/konsultasi/hasil_konsultasi_pdf', $data);

        // Inisialisasi Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output PDF ke browser
        $dompdf->stream("hasil_konsultasi_{$id_konsultasi}.pdf", ["Attachment" => true]);
    }
}