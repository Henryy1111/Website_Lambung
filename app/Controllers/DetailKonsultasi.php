<?php

namespace App\Controllers;

use App\Models\DetailKonsultasiModel;

class DetailKonsultasi extends BaseController
{
    public function index($id_konsultasi = null)
    {
        // Akses hanya untuk admin dan pakar (jika role kamu 'dokter', ubah jadi 'pakar' di sini)
        if (!in_array(session()->get('role'), ['admin', 'dokter'])) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $model = new DetailKonsultasiModel();

        if ($id_konsultasi) {
            $data['detail'] = $model->getByKonsultasi($id_konsultasi);
            $data['id_konsultasi'] = $id_konsultasi;
        } else {
            $data['detail'] = $model->getAllDetail();
            $data['id_konsultasi'] = null;
        }

        return view('detailkonsultasi/index', $data);
    }

    public function hapus($id_detail)
    {
        // Akses hanya untuk admin dan pakar
        if (!in_array(session()->get('role'), ['admin', 'dokter'])) {
            return redirect()->to('/detailkonsultasi')->with('error', 'Akses ditolak.');
        }

        $model = new DetailKonsultasiModel();
        $model->delete($id_detail);

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}