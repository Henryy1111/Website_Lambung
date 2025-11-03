<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DetailRuleModel;
use App\Models\RuleModel;
use App\Models\GejalaModel;
use App\Models\BobotcfModel;

class DetailRule extends BaseController
{
    protected $detailRuleModel;
    protected $ruleModel;
    protected $gejalaModel;
    protected $bobotcfModel;

    public function __construct()
    {
        $this->detailRuleModel = new DetailRuleModel();
        $this->ruleModel       = new RuleModel();
        $this->gejalaModel     = new GejalaModel();
        $this->bobotcfModel    = new BobotcfModel();
    }

    // Halaman pilih rule (baru)
    public function pilihrule()
    {
        $rules = $this->ruleModel
            ->select('rule.*, penyakit.nama_penyakit')
            ->join('penyakit', 'penyakit.id_penyakit = rule.id_penyakit')
            ->findAll();

        return view('detailrule/pilihrule', [
            'rules' => $rules
        ]);
    }

    // Menampilkan semua detail rule berdasarkan rule tertentu
    public function index($id_rule = null)
    {
        if (!$id_rule) {
            return redirect()->to('/detailrule/pilih-rule')->with('error', 'ID Rule tidak ditemukan.');
        }

        $rule = $this->ruleModel
            ->select('rule.*, penyakit.nama_penyakit')
            ->join('penyakit', 'penyakit.id_penyakit = rule.id_penyakit')
            ->where('rule.id_rule', $id_rule)
            ->first();

        if (!$rule) {
            return redirect()->to('/rule')->with('error', 'Rule tidak ditemukan.');
        }

        $details = $this->detailRuleModel
            ->select('detail_rule.*, gejala.kode_gejala, gejala.deskripsi_gejala, bobotcf.nilaiCF')
            ->join('gejala', 'gejala.id_gejala = detail_rule.id_gejala')
            ->join('bobotcf', 'bobotcf.id_bobotCF = detail_rule.id_bobotCF')
            ->where('detail_rule.id_rule', $id_rule)
            ->findAll();

        return view('detailrule/index', [
            'rule'    => $rule,
            'details' => $details
        ]);
    }

    // Menampilkan form tambah detail rule
    public function tambah($id_rule = null)
    {
        if (!$id_rule) {
            return redirect()->to('/detailrule/pilih-rule')->with('error', 'Silakan pilih Rule terlebih dahulu.');
        }

        $rule = $this->ruleModel
            ->select('rule.*, penyakit.nama_penyakit')
            ->join('penyakit', 'penyakit.id_penyakit = rule.id_penyakit')
            ->where('rule.id_rule', $id_rule)
            ->first();

        if (!$rule) {
            return redirect()->to('/rule')->with('error', 'Rule tidak ditemukan.');
        }

        return view('detailrule/tambah', [
            'rule'        => $rule,
            'gejalaList'  => $this->gejalaModel->findAll(),
            'bobotcfList' => $this->bobotcfModel->findAll()
        ]);
    }

    // Simpan data detail rule
    public function simpan()
    {
        $id_rule    = $this->request->getPost('id_rule');
        $gejala_ids = $this->request->getPost('gejala_ids');
        $cf_values  = $this->request->getPost('cf_values');

        if (!$id_rule || empty($gejala_ids)) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal satu gejala.');
        }

        $inserted = false;
        foreach ($gejala_ids as $id_gejala) {
            if (!empty($cf_values[$id_gejala])) {
                $this->detailRuleModel->insert([
                    'id_rule'    => $id_rule,
                    'id_gejala'  => $id_gejala,
                    'id_bobotCF' => $cf_values[$id_gejala],
                ]);
                $inserted = true;
            }
        }

        if (!$inserted) {
            return redirect()->back()->withInput()->with('error', 'Nilai CF harus diisi untuk setiap gejala yang dipilih.');
        }

        return redirect()->to('/detailrule/index/' . $id_rule)->with('success', 'Detail Rule berhasil ditambahkan.');
    }

    // Form edit
    public function edit($id_detail_rule = null)
    {
        if (!$id_detail_rule) {
            return redirect()->to('/rule')->with('error', 'ID Detail Rule tidak ditemukan.');
        }

        $detail = $this->detailRuleModel
            ->select('detail_rule.*, rule.id_penyakit')
            ->join('rule', 'rule.id_rule = detail_rule.id_rule')
            ->where('id_detail_rule', $id_detail_rule)
            ->first();

        if (!$detail) {
            return redirect()->to('/rule')->with('error', 'Detail Rule tidak ditemukan.');
        }

        return view('detailrule/edit', [
            'detail'       => $detail,
            'gejalaList'   => $this->gejalaModel->findAll(),
            'bobotcfList'  => $this->bobotcfModel->findAll()
        ]);
    }

    // Simpan update
    public function update($id_detail_rule = null)
    {
        if (!$id_detail_rule) {
            return redirect()->to('/rule')->with('error', 'ID Detail Rule tidak ditemukan.');
        }

        $id_gejala  = $this->request->getPost('id_gejala');
        $id_bobotCF = $this->request->getPost('id_bobotCF');

        if (!$id_gejala || !$id_bobotCF) {
            return redirect()->back()->withInput()->with('error', 'Semua field harus diisi.');
        }

        $detail = $this->detailRuleModel->find($id_detail_rule);
        if (!$detail) {
            return redirect()->to('/rule')->with('error', 'Detail Rule tidak ditemukan.');
        }

        $this->detailRuleModel->update($id_detail_rule, [
            'id_gejala'   => $id_gejala,
            'id_bobotCF'  => $id_bobotCF,
        ]);

        return redirect()->to('/detailrule/index/' . $detail['id_rule'])->with('success', 'Detail Rule berhasil diperbarui.');
    }

    // Hapus detail rule
    public function hapus($id_detail_rule = null)
    {
        if (!$id_detail_rule) {
            return redirect()->to('/rule')->with('error', 'ID Detail Rule tidak ditemukan.');
        }

        $detail = $this->detailRuleModel->find($id_detail_rule);
        if (!$detail) {
            return redirect()->to('/rule')->with('error', 'Detail Rule tidak ditemukan.');
        }

        $this->detailRuleModel->delete($id_detail_rule);

        return redirect()->to('/detailrule/index/' . $detail['id_rule'])->with('success', 'Detail Rule berhasil dihapus.');
    }
}