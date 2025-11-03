<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use App\Models\KonsultasiModel;

class Pengguna extends BaseController
{
    private function cekAkses()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function index()
    {
        if ($this->cekAkses()) return $this->cekAkses();

        $model = new PenggunaModel();
        $data['pengguna'] = $model->findAll();
        return view('pengguna/index', $data);
    }

    public function tambah()
    {
        if ($this->cekAkses()) return $this->cekAkses();

        return view('pengguna/tambah');
    }

    public function simpan()
    {
        if ($this->cekAkses()) return $this->cekAkses();

        $model = new PenggunaModel();

        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        $data = [
            'nama_pengguna'  => $this->request->getPost('nama_pengguna'),
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
            'alamat'         => $this->request->getPost('alamat'),
            'jenis_kelamin'  => $this->request->getPost('jenis_kelamin'),
            'username'       => $this->request->getPost('username'),
            'password'       => $password,
            'role'           => $this->request->getPost('role'),
        ];

        $model->insert($data);
        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil disimpan');
    }

    public function edit($id)
    {
        if ($this->cekAkses()) return $this->cekAkses();

        $model = new PenggunaModel();
        $data['pengguna'] = $model->find($id);

        if (!$data['pengguna']) {
            return redirect()->to('/pengguna')->with('error', 'Data pengguna tidak ditemukan');
        }

        return view('pengguna/edit', $data);
    }

    public function update($id)
    {
        if ($this->cekAkses()) return $this->cekAkses();

        $model = new PenggunaModel();
        $dataLama = $model->find($id);

        if (!$dataLama) {
            return redirect()->to('/pengguna')->with('error', 'Data pengguna tidak ditemukan');
        }

        $data = [
            'nama_pengguna'  => $this->request->getPost('nama_pengguna'),
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
            'alamat'         => $this->request->getPost('alamat'),
            'jenis_kelamin'  => $this->request->getPost('jenis_kelamin'),
            'username'       => $this->request->getPost('username'),
            'role'           => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);
        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil diedit');
    }

    public function hapus($id)
    {
        if ($this->cekAkses()) return $this->cekAkses();

        $penggunaModel = new PenggunaModel();
        $konsultasiModel = new KonsultasiModel();

        $pengguna = $penggunaModel->find($id);
        if (!$pengguna) {
            return redirect()->to('/pengguna')->with('error', 'Data pengguna tidak ditemukan');
        }

        // Cek apakah pengguna masih memiliki data konsultasi
        $cekRelasi = $konsultasiModel->where('id_pengguna', $id)->countAllResults();
        if ($cekRelasi > 0) {
            return redirect()->to('/pengguna')->with('error', 'Tidak bisa menghapus karena relasi dengan data konsultasi. Jika ingin menghapus data pengguna ini hapus di bagian data konsultasi dulu!');
        }

        $penggunaModel->delete($id);
        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil dihapus');
    }
}
