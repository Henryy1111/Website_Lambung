<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use App\Models\PenyakitModel;
use App\Models\GejalaModel;
use App\Models\RuleModel;
use App\Models\BobotcfModel;
use App\Models\KonsultasiModel;
use App\Models\DetailKonsultasiModel;
use App\Models\DetailRuleModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan melakukan login terlebih dahulu untuk akses dashboard ini.');
        }

        $penggunaModel         = new PenggunaModel();
        $penyakitModel         = new PenyakitModel();
        $gejalaModel           = new GejalaModel();
        $ruleModel             = new RuleModel();
        $bobotCFModel          = new BobotcfModel();
        $konsultasiModel       = new KonsultasiModel();
        $detailkonsultasiModel = new DetailKonsultasiModel();
        $detailRuleModel       = new DetailRuleModel();

        $jumlahpengguna         = $penggunaModel->countAll();
        $jumlahpenyakit         = $penyakitModel->countAll();
        $jumlahgejala           = $gejalaModel->countAll();
        $jumlahrule             = $ruleModel->countAll();
        $jumlahCF               = $bobotCFModel->countAll();
        $jumlahkonsultasi       = $konsultasiModel->countAll();
        $jumlahdetailkonsultasi = $detailkonsultasiModel->countAll();
        $jumlahdetailrule       = $detailRuleModel->countAll();

        // Ambil data jumlah konsultasi per penyakit
         $konsultasiByPenyakit = $konsultasiModel->getCountByPenyakit();

        $data = [
            'jumlahpengguna'         => $jumlahpengguna,
            'jumlahpenyakit'         => $jumlahpenyakit,
            'jumlahgejala'           => $jumlahgejala,
            'jumlahrule'             => $jumlahrule,
            'jumlahCF'               => $jumlahCF,
            'jumlahkonsultasi'       => $jumlahkonsultasi,
            'jumlahdetailkonsultasi' => $jumlahdetailkonsultasi,
            'konsultasiByPenyakit'   => $konsultasiByPenyakit,
            'jumlahdetailrule'       => $jumlahdetailrule,

        ];

        return view('dashboard', $data);
    }
}