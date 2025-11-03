<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Login extends BaseController
{
    // Menampilkan halaman login
    public function index()
    {
        return view('login');
    }

    // Proses autentikasi
    public function auth()
    {
        $session  = session();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Gunakan raw SQL untuk login case-sensitive
        $db = \Config\Database::connect();
        $sql = "SELECT * FROM pengguna WHERE BINARY username = ?";
        $query = $db->query($sql, [$username]);
        $pengguna = $query->getRowArray();

        if (!$pengguna) {
            return redirect()->back()->with('error', 'Username tidak ditemukan!');
        }

        if ($pengguna['role'] === 'pasien') {
            if (password_verify($password, $pengguna['password'])) {
                return $this->setSessionAndRedirect($pengguna);
            } else {
                return redirect()->back()->with('error', 'Password salah!');
            }
        } else {
            if ($password === $pengguna['password']) {
                return $this->setSessionAndRedirect($pengguna);
            } else {
                return redirect()->back()->with('error', 'Password salah!');
            }
        }
    }

    // Set session dan arahkan ke halaman sesuai role
    private function setSessionAndRedirect($pengguna)
    {
        $session = session();
        $data = [
            'id_pengguna' => $pengguna['id_pengguna'],
            'username'    => $pengguna['username'],
            'role'        => $pengguna['role'],
            'logged_in'   => true
        ];

        $session->set($data);

        if ($pengguna['role'] === 'admin' || $pengguna['role'] === 'dokter') {
            return redirect()->to('/dashboard')->with('success', 'Login berhasil sebagai ' . $pengguna['role']);
        } else {
            return redirect()->to('/home')->with('success', 'Login berhasil sebagai pasien');
        }
    }

    // Proses logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout dari sistem.');
    }
}