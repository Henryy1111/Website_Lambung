<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Penyakit Lambung</h1>
    </div>

    <?php
    // Card untuk data-data dalam sistem ini ada 7 untuk admin dan untuk dokter 6
    $cards = [];

    if (session()->get('role') === 'admin') {
        $cards[] = [
            'link'  => base_url('pengguna'),
            'title' => 'Setup Data Pengguna',
            'count' => $jumlahpengguna . ' Data Pengguna',
            'icon'  => 'fas fa-users',
            'color' => 'primary'
        ];
    }

    $cards[] = [
        'link'  => base_url('penyakit'),
        'title' => 'Setup Data Penyakit',
        'count' => $jumlahpenyakit . ' Data Penyakit',
        'icon'  => 'fas fa-notes-medical',
        'color' => 'info'
    ];

    $cards[] = [
        'link'  => base_url('gejala'),
        'title' => 'Setup Data Gejala',
        'count' => $jumlahgejala . ' Data Gejala',
        'icon'  => 'fas fa-stethoscope',
        'color' => 'warning'
    ];

    $cards[] = [
        'link'  => base_url('rule'),
        'title' => 'Seting Data Rule (Aturan)',
        'count' => $jumlahrule . ' Data Rule',
        'icon'  => 'fas fa-heartbeat',
        'color' => 'danger'
    ];

    $cards[] = [
    'link'  => base_url('detailrule/pilihrule'),
    'title' => 'Data Detail Rule',
    'count' => $jumlahdetailrule . ' Detail Rule',
    'icon'  => 'fas fa-list-alt',
    'color' => 'warning'
    ];

    $cards[] = [
        'link'  => base_url('bobotcf'),
        'title' => 'Seting Bobot CF',
        'count' => $jumlahCF . ' Bobot CF',
        'icon'  => 'fas fa-medkit',
        'color' => 'dark'
    ];

    $cards[] = [
        'link'  => base_url('konsultasi'),
        'title' => 'Konsultasi',
        'count' => $jumlahkonsultasi . ' Konsultasi',
        'icon'  => 'fas fa-tasks',
        'color' => 'secondary'
    ];

    $cards[] = [
        'link'  => base_url('detailkonsultasi'),
        'title' => 'Detail Konsultasi',
        'count' => $jumlahdetailkonsultasi . ' Detail Konsultasi',
        'icon'  => 'fas fa-file-alt',
        'color' => 'success'
    ];

    $chunks = array_chunk($cards, 3);
    ?>

    <?php foreach ($chunks as $chunk): ?>
        <div class="row">
            <?php foreach ($chunk as $card): ?>
                <div class="col-xl-4 col-md-6 mb-4">
                    <a href="<?= $card['link'] ?>" style="text-decoration: none;">
                        <div class="card border-left-<?= $card['color'] ?> shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><?= $card['title'] ?></div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $card['count'] ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="<?= $card['icon'] ?> fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <!-- Progress Bar untuk Konsultasi per Penyakit -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-dark">Statistik Konsultasi Penyakit</h6>
                </div>
                <div class="card-body">
                    <?php
                    // Cari total konsultasi dulu untuk persentase
                    $totalKonsultasi = array_sum(array_column($konsultasiByPenyakit, 'jumlah'));
                    ?>
                    <?php if ($totalKonsultasi > 0): ?>
                        <?php foreach ($konsultasiByPenyakit as $item): 
                            $percent = round(($item['jumlah'] / $totalKonsultasi) * 100);
                            ?>
                            <h5 class="small font-weight-bold"><?= esc($item['nama_penyakit']) ?> <span class="float-right"><?= $percent ?>%</span></h5>
                            <div class="progress mb-4">
                                <div class="progress-bar bg-info" role="progressbar" style="width: <?= $percent ?>%" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center">Belum ada data konsultasi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>