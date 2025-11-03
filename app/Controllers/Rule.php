<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RuleModel;
use App\Models\PenyakitModel;

class Rule extends BaseController
{
    protected $ruleModel;
    protected $penyakitModel;

    public function __construct()
    {
        $this->ruleModel     = new RuleModel();
        $this->penyakitModel = new PenyakitModel();
    }

    // Tampilkan semua rule
    public function index()
    {
        $rules = $this->ruleModel
            ->select('rule.*, penyakit.kode_penyakit, penyakit.nama_penyakit')
            ->join('penyakit', 'penyakit.id_penyakit = rule.id_penyakit')
            ->findAll();

        return view('rule/index', ['rules' => $rules]);
    }

    // Form tambah rule
    public function tambah()
    {
        return view('rule/tambah', [
            'penyakitList' => $this->penyakitModel->findAll()
        ]);
    }

    // Simpan rule baru
    public function simpan()
    {
        $id_penyakit = $this->request->getPost('id_penyakit');

        if (!$id_penyakit) {
            return redirect()->back()->withInput()->with('error', 'Pilih salah satu penyakit.');
        }

        $this->ruleModel->insert([
            'id_penyakit' => $id_penyakit
        ]);

        return redirect()->to('/rule')->with('success', 'Rule berhasil ditambahkan.');
    }

    // Form edit rule
    public function edit($id)
    {
        $rule = $this->ruleModel->find($id);
        if (!$rule) {
            return redirect()->to('/rule')->with('error', 'Data rule tidak ditemukan.');
        }

        return view('rule/edit', [
            'rule'         => $rule,
            'penyakitList' => $this->penyakitModel->findAll()
        ]);
    }

    // Update rule
    public function update($id)
    {
        $id_penyakit = $this->request->getPost('id_penyakit');

        if (!$id_penyakit) {
            return redirect()->back()->withInput()->with('error', 'Pilih penyakit.');
        }

        $this->ruleModel->update($id, [
            'id_penyakit' => $id_penyakit
        ]);

        return redirect()->to('/rule')->with('success', 'Rule berhasil diperbarui.');
    }

    // Hapus rule
    public function hapus($id)
    {
        $rule = $this->ruleModel->find($id);
        if (!$rule) {
            return redirect()->to('/rule')->with('error', 'Rule tidak ditemukan.');
        }

        $this->ruleModel->delete($id);
        return redirect()->to('/rule')->with('success', 'Rule berhasil dihapus.');
    }
}