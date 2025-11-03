<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenggunaModel;

class Registrasi extends BaseController
{
    public function index()
    {
        return view('registrasi'); // pastikan file registrasi.php ada di folder Views
    }

    public function simpan()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'nama_pengguna'   => 'required',
            'tanggal_lahir'   => 'required|valid_date',
            'alamat'          => 'required',
            'jenis_kelamin'   => 'required|in_list[Laki-laki,Perempuan]',
            'username'        => 'required|min_length[4]',
            'password'        => 'required|min_length[4]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $penggunaModel = new PenggunaModel();

        $data = [
            'nama_pengguna'  => $this->request->getPost('nama_pengguna'),
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
            'alamat'         => $this->request->getPost('alamat'),
            'jenis_kelamin'  => $this->request->getPost('jenis_kelamin'),
            'username'       => $this->request->getPost('username'),
            'password'       => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'           => 'pasien' // default untuk registrasi
        ];

        $penggunaModel->insert($data);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan login!');
    }
}