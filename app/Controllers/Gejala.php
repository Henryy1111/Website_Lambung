<?php

namespace App\Controllers;

use App\Models\GejalaModel;

class Gejala extends BaseController
{
    public function index()
    {
        $model = new GejalaModel();
        $data['gejala'] = $model->findAll();
        return view('gejala/index', $data);
    }

    public function tambah()
    {
        return view('gejala/tambah');
    }

    public function simpan()
    {
        $model = new GejalaModel();

        $data = [
            'kode_gejala'        => $this->request->getPost('kode_gejala'),
            'deskripsi_gejala'   => $this->request->getPost('deskripsi_gejala'),
        ];

        $model->insert($data);
        return redirect()->to('/gejala')->with('success', 'Data gejala berhasil disimpan');
    }

    public function edit($id)
    {
        $model = new GejalaModel();
        $data['gejala'] = $model->find($id);

        if (!$data['gejala']) {
            return redirect()->to('/gejala')->with('error', 'Gagal simpan data gejala');
        }

        return view('gejala/edit', $data);
    }

    public function update($id)
    {
        $model = new GejalaModel();
        $dataLama = $model->find($id);

        if (!$dataLama) {
            return redirect()->to('/gejala')->with('error', 'Data gejala tidak ada');
        }

        $data = [
            'kode_gejala'        => $this->request->getPost('kode_gejala'),
            'deskripsi_gejala'   => $this->request->getPost('deskripsi_gejala'),
        ];

        $model->update($id, $data);
        return redirect()->to('/gejala')->with('success', 'Data gejala berhasil diedit');
    }

    public function hapus($id)
    {
        $model = new GejalaModel();
        $data = $model->find($id);

        if (!$data) {
            return redirect()->to('/gejala')->with('error', 'Data gejala tidak ditemukan.');
        }

        try {
            $model->delete($id);
            return redirect()->to('/gejala')->with('success', 'Data gejala berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->to('/gejala')->with('error', 'Data gejala tidak bisa dihapus karena masih digunakan di data rule. Jika ingin menghapus data gejala ini silahkan menghapus data rule terlebih dahulu!');
        }
    }
}