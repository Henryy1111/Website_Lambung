<?php

namespace App\Controllers;

use App\Models\PenyakitModel;

class Penyakit extends BaseController
{
    public function index()
    {
        $model = new PenyakitModel();
        $data['penyakit'] = $model->findAll();
        return view('penyakit/index', $data);
    }

    public function tambah()
    {
        return view('penyakit/tambah');
    }

    public function simpan()
    {
        $model = new PenyakitModel();

        $data = [
            'kode_penyakit' => $this->request->getPost('kode_penyakit'),
            'nama_penyakit' => $this->request->getPost('nama_penyakit'),
        ];

        $model->insert($data);
        return redirect()->to('/penyakit')->with('success', 'Data penyakit berhasil disimpan');
    }

    public function edit($id)
    {
        $model = new PenyakitModel();
        $data['penyakit'] = $model->find($id);

        if (!$data['penyakit']) {
            return redirect()->to('/penyakit')->with('error', 'Data penyakit tidak ditemukan');
        }

        return view('penyakit/edit', $data);
    }

    public function update($id)
    {
        $model = new PenyakitModel();
        $dataLama = $model->find($id);

        if (!$dataLama) {
            return redirect()->to('/penyakit')->with('error', 'Data penyakit tidak ditemukan');
        }

        $data = [
            'kode_penyakit' => $this->request->getPost('kode_penyakit'),
            'nama_penyakit' => $this->request->getPost('nama_penyakit'),
        ];

        $model->update($id, $data);
        return redirect()->to('/penyakit')->with('success', 'Data penyakit berhasil diperbarui');
    }

    public function hapus($id)
    {
        $model = new PenyakitModel();
        $data = $model->find($id);

        if (!$data) {
            return redirect()->to('/penyakit')->with('error', 'Data penyakit tidak ditemukan');
        }

        try {
            $model->delete($id);
            return redirect()->to('/penyakit')->with('success', 'Data penyakit berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->to('/penyakit')->with('error', 'Data penyakit tidak dapat dihapus karena masih digunakan di data rule. Jika ingin meghapus data lakukan hapus pada data rule terlebih dahulu!');
        }
    }
}