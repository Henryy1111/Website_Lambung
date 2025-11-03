<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Hasil Konsultasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <h2 class="mb-4 text-center">Hasil Konsultasi Deteksi Penyakit Lambung</h2>

    <!-- Hasil Diagnosis Utama -->
    <?php if (!empty($penyakit) && !empty($konsultasi)): ?>
        <?php
            // Mapping penyakit ke saran/rekomendasi obat
            $rekomendasiObat = [
                'Maag' => 'Obat Mylanta Sirup, Mylanta Tablet, Promag Suspensi, Promag Double Action Tablet, Polysilane Tablet, Polysilane Max Tablet, dan Antasida Doen Tablet. Saran, jangan terlalu makan-makanan yang mengandung pedas, setelah makan dibiasakan untuk tidak langsung bertiduran, dan ketika sakit maag silahkan coba membuat minuman jahe hangat sambil minum perlahan-lahan.',
                'Gastritis' => 'Minum antasida seperti Promag atau Mylanta setelah makan, cimetidine, nizatidine, dan famotidine. Saran, kurangkan berminuman beralkohol karena dapat merusak lambung jika lambung anda tidak kuat untuk megkonsumsinya, hindari makanan-makanan yang pedas (boleh makan tapi jangan sering), dan jangan telat makan (boleh makan sedikit yang penting perut ada isinya).',
                'Dispepsia' => 'Obat Prokinetik, Antasida, Lansoprazole, dan Omeprazole. Saran, jaga pola makan yang baik (boleh makan pedas dan berlemak tetapi harus ingat untuk tidak sering makan setiap hari), dan hindari dari stess yang berlebihan (boleh memikirkan sesuatu tetapi ingat untuk menjaga kesehatan).',
                'Dispepsia Fungsional' => 'Obat Mylanta, Tagamet HB, Pepcid AC, dan Axid AR. Saran, hindari kopi dan makanan pedas, konsumsi obat sesuai anjuran dokter atau rekomendasi dari apotek terdekat.',
                'Gastroparesis' => 'Obat Metoclopramide,  erythromycin, domperidone, dan ondansetron. Saran, hidari mengonsumsi minuman bersoda, Sementara makan makanan yang berbubur atau sudah halus, dan mengonsumsi minuman dengan kandungan gula dan garam yang cukup.',
                'GERD' => 'Obat Nexium Mups, Polysilane Suspensi, Cimetidine, Omeprazole, Gastin Force Sirup, dan  Promag Double Action. Saran, hindari makanan pedas dan asam, konsumsi Omeprazole 20mg sebelum makan , dan jangan telat makan.',
                'Gastroenteritis' => 'Obat antidiare, seperti attapulgite. Saran, perbanyak makan sedikit-sedikit tapi sering, mengonsumsi minuman berenergi untuk menggantikan elektrolit dalam tubuh seperti energe dan milo, dan lebih banyak waktu untuk beristirahat.',
                'Kanker Lambung' => 'Obat Capecitabine, Carboplatin, Cisplatin, Docetaxel, Epirubicin, Irinotecan, Oxaliplatin, Paclitaxel, dan Trifluridine. Saran, istirahat cukup, hindari stres, nmenjaga pola makan, dan jika masih sakit harus melakukan operasi agar dapat mengurangi resiko linnya.',
                'Tukak Lambung' => 'Obat Esomeprazole, Lansoprazole, Omeprazole, Pantoprazole, Rabeprazole, dan  amoxicillin. Saran, hindari makan larut malam, menghindari konsumsi susu dan makanan yang dapat mengiritasi dinding lambung, dan Beristirahat yang cukup.',
                'Tumor Lambung' => 'Obat Capecitabine, Carboplatin, Cisplatin, Docetaxel, Epirubicin, Irinotecan, Oxaliplatin, Paclitaxel, dan Trifluridine. Saran, istirahat cukup, hindari stres, nmenjaga pola makan, dan jika masih sakit harus melakukan operasi agar dapat mengurangi resiko linnya.',
                // Tambahkan penyakit lainnya sesuai kebutuhan
            ];

            $namaPenyakit = $penyakit['nama_penyakit'];
            $saranObat = $rekomendasiObat[$namaPenyakit] ?? 'Belum ada rekomendasi obat untuk penyakit ini.';
        ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-success text-white">
                <strong>Hasil Diagnosis Sistem</strong>
            </div>
            <div class="card-body">
                <p><strong>Penyakit:</strong> <?= esc($namaPenyakit) ?></p>
                <p><strong>Persentase Keyakinan:</strong> <?= number_format($konsultasi['CF_total'] * 100, 2) ?>%</p>
                <hr>
                <p><strong>Saran / Rekomendasi Obat:</strong> <?= esc($saranObat) ?></p>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Data penyakit atau hasil konsultasi tidak ditemukan.</div>
    <?php endif; ?>

    <!-- Ambil hasil diagnosis keseluruhan dari flash atau session -->
    <?php
        $hasil_semua = session()->getFlashdata('hasil_semua') ?? $hasil_semua ?? [];
    ?>

    <?php if (!empty($hasil_semua)): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <strong>Hasil Diagnosis Keseluruhan</strong>
            </div>
            <div class="card-body p-3">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Penyakit</th>
                            <th>Persentase Keyakinan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasil_semua as $i => $h): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($h['nama_penyakit']) ?></td>
                                <td><strong><?= number_format($h['cf'], 2) ?>%</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Gejala yang dipilih -->
    <?php if (!empty($detail) && !empty($gejala)): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-secondary text-white">
                <strong>Gejala yang Anda Jawab</strong>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Deskripsi Gejala</th>
                                <th>Nilai Keyakinan Anda (CF)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detail as $i => $d): 
                                $id_gejala = $d['id_gejala'];
                                $deskripsi = $gejala[$id_gejala] ?? '-';
                                $nilaiCF = number_format(floatval($d['nilaiCF_pengguna']), 2);
                            ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($deskripsi) ?></td>
                                    <td><?= $nilaiCF ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Navigasi Tombol -->
                <div class="d-flex justify-content-between mt-3">
                    <a href="<?= base_url('/') ?>" class="btn btn-outline-danger">Kembali ke Beranda</a>
                    <?php if (!empty($konsultasi['id_konsultasi'])): ?>
                        <a href="<?= base_url('/hasilkonsultasi/pdf/' . $konsultasi['id_konsultasi']) ?>" target="_blank" class="btn btn-success">Download PDF</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">Belum ada gejala yang dijawab atau konsultasi tidak lengkap.</div>
    <?php endif; ?>
</div>

</body>
</html>