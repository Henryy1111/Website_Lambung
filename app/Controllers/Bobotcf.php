<?php

namespace App\Controllers;

use App\Models\BobotcfModel;

class Bobotcf extends BaseController
{
    public function index()
    {
        $model = new BobotcfModel();
        $data['bobotcf'] = $model->findAll();
        return view('bobotcf/index', $data);
    }

    public function tambah()
    {
        return view('bobotcf/tambah');
    }

    public function simpan()
    {
        $model = new BobotcfModel();

        $nilaiInput = $this->request->getPost('nilaiCF');
        $nilai = (float) str_replace(',', '.', $nilaiInput); // ubah koma jadi titik

        $data = [
            'bobotCF' => $this->request->getPost('bobotCF'),
            'nilaiCF' => $nilai,
        ];

        $model->insert($data);
        return redirect()->to('/bobotcf')->with('success', 'Data bobot CF berhasil disimpan');
    }

    public function edit($id)
    {
        $model = new BobotcfModel();
        $data['bobotcf'] = $model->find($id);

        if (!$data['bobotcf']) {
            return redirect()->to('/bobotcf')->with('error', 'Data tidak ditemukan');
        }

        return view('bobotcf/edit', $data);
    }

    public function update($id)
    {
        $model = new BobotcfModel();
        $dataLama = $model->find($id);

        if (!$dataLama) {
            return redirect()->to('/bobotcf')->with('error', 'Data tidak ditemukan');
        }

        $nilaiInput = $this->request->getPost('nilaiCF');
        $nilai = (float) str_replace(',', '.', $nilaiInput); // ubah koma jadi titik

        $data = [
            'bobotCF' => $this->request->getPost('bobotCF'),
            'nilaiCF' => $nilai,
        ];

        $model->update($id, $data);
        return redirect()->to('/bobotcf')->with('success', 'Data berhasil diperbarui');
    }

    public function hapus($id)
    {
        $model = new BobotcfModel();
        $data = $model->find($id);

        if (!$data) {
            return redirect()->to('/bobotcf')->with('error', 'Data tidak ditemukan');
        }

        $model->delete($id);
        return redirect()->to('/bobotcf')->with('success', 'Data berhasil dihapus');
    }
}