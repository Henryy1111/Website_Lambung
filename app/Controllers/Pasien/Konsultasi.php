<?php

namespace App\Controllers\Pasien;

use App\Controllers\BaseController;
use App\Models\GejalaModel;
use App\Models\RuleModel;
use App\Models\KonsultasiModel;
use App\Models\DetailKonsultasiModel;
use App\Models\PenyakitModel;
use App\Models\BobotcfModel;
use App\Models\DetailRuleModel;

class Konsultasi extends BaseController
{
    protected $gejalaModel;
    protected $ruleModel;
    protected $konsultasiModel;
    protected $detailKonsultasiModel;
    protected $penyakitModel;
    protected $bobotcfModel;
    protected $detailRuleModel;

    public function __construct()
    {
        $this->gejalaModel = new GejalaModel();
        $this->ruleModel = new RuleModel();
        $this->konsultasiModel = new KonsultasiModel();
        $this->detailKonsultasiModel = new DetailKonsultasiModel();
        $this->penyakitModel = new PenyakitModel();
        $this->bobotcfModel = new BobotcfModel();
        $this->detailRuleModel = new DetailRuleModel();
    }

    private function hanyaUntukPasien()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'pasien') {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu sebagai pasien.');
        }
        return null;
    }

    public function form()
    {
        if ($redirect = $this->hanyaUntukPasien()) return $redirect;

        $data['gejala'] = $this->gejalaModel->findAll();
        return view('pasien/konsultasi/form_konsultasi', $data);
    }

    public function simpan()
    {
        if ($redirect = $this->hanyaUntukPasien()) return $redirect;

        $id_pengguna = session()->get('id_pengguna');
        $gejala_input = $this->request->getPost('gejala');

        if (!$gejala_input || empty($gejala_input)) {
            return redirect()->back()->with('error', 'Silakan isi semua gejala dengan tingkat keyakinan.');
        }

        // Ambil hanya gejala dengan nilai CF >= 0.4
        $fakta = [];
        foreach ($gejala_input as $id_gejala => $cf_user) {
            $cf_user = floatval($cf_user);
            if ($cf_user >= 0.4) {
                $fakta[$id_gejala] = $cf_user;
            }
        }

        if (empty($fakta)) {
            return redirect()->back()->with('error', 'Tidak ada gejala yang lolos ambang batas keyakinan.');
        }

        // Hitung CF
        $rules = $this->ruleModel->findAll();
        $cf_hasil = []; // id_penyakit => cf_tertinggi

        foreach ($rules as $rule) {
            $id_rule = $rule['id_rule'];
            $id_penyakit = $rule['id_penyakit'];

            $detail_rules = $this->detailRuleModel->where('id_rule', $id_rule)->findAll();
            $cf_array = [];

            foreach ($detail_rules as $detail) {
                $id_gejala = $detail['id_gejala'];
                $cf_pakar = (float) $this->bobotcfModel->find($detail['id_bobotCF'])['nilaiCF'];

                if (isset($fakta[$id_gejala])) {
                    $cf_user = $fakta[$id_gejala];
                    $cf_array[] = $cf_user * $cf_pakar;
                }
            }

            if (count($cf_array) > 0) {
                $cf_final = $cf_array[0];
                for ($i = 1; $i < count($cf_array); $i++) {
                    $cf_final = $cf_final + $cf_array[$i] * (1 - $cf_final);
                }

                // Simpan nilai tertinggi dari semua rule untuk penyakit yang sama
                if (isset($cf_hasil[$id_penyakit])) {
                    $cf_hasil[$id_penyakit] = max($cf_hasil[$id_penyakit], $cf_final);
                } else {
                    $cf_hasil[$id_penyakit] = $cf_final;
                }
            }
        }

        // Ambil semua penyakit dan bentuk hasil akhir
        $penyakitList = $this->penyakitModel->findAll();
        $hasil_semua = [];

        foreach ($penyakitList as $penyakit) {
            $id = $penyakit['id_penyakit'];
            $cf = isset($cf_hasil[$id]) ? $cf_hasil[$id] : 0;

            $hasil_semua[] = [
                'id_penyakit' => $id,
                'nama_penyakit' => $penyakit['nama_penyakit'],
                'cf' => round($cf * 100, 2)
            ];
        }

        usort($hasil_semua, fn($a, $b) => $b['cf'] <=> $a['cf']);

        $diagnosa_utama = $hasil_semua[0];
        $id_penyakit = $diagnosa_utama['id_penyakit'];
        $cf_utama = $diagnosa_utama['cf'] / 100;

        // Simpan ke tabel konsultasi
        $this->konsultasiModel->insert([
            'id_pengguna' => $id_pengguna,
            'id_penyakit' => $id_penyakit,
            'tanggal_konsultasi' => date('Y-m-d H:i:s'),
            'CF_total' => $cf_utama
        ]);
        $id_konsultasi = $this->konsultasiModel->insertID();

        // Simpan ke detail_konsultasi
        foreach ($gejala_input as $id_gejala => $cf) {
            $this->detailKonsultasiModel->insert([
                'id_konsultasi' => $id_konsultasi,
                'id_gejala' => $id_gejala,
                'nilaiCF_pengguna' => floatval($cf)
            ]);
        }

        session()->setFlashdata('hasil_semua', $hasil_semua);
        return redirect()->to('/pasien/konsultasi/hasil/' . $id_konsultasi);
    }

    public function hasil($id_konsultasi)
    {
        if ($redirect = $this->hanyaUntukPasien()) return $redirect;

        $data['konsultasi'] = $this->konsultasiModel->find($id_konsultasi);
        $data['detail'] = $this->detailKonsultasiModel->where('id_konsultasi', $id_konsultasi)->findAll();
        $data['penyakit'] = $this->penyakitModel->find($data['konsultasi']['id_penyakit'] ?? '');
        $gejala_ids = array_column($data['detail'], 'id_gejala');
        $gejala = $this->gejalaModel->whereIn('id_gejala', $gejala_ids)->findAll();

        $data['gejala'] = [];
        foreach ($gejala as $g) {
            $data['gejala'][$g['id_gejala']] = $g['deskripsi_gejala'];
        }

        $data['hasil_semua'] = session()->getFlashdata('hasil_semua');
        return view('pasien/konsultasi/hasil_konsultasi', $data);
    }
}