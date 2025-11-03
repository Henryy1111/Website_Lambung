<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Konsultasi</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            margin: 30px;
            color: #000;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .section-title {
            font-weight: bold;
            margin-top: 30px;
            margin-bottom: 10px;
        }
        .info {
            margin-bottom: 15px;
            line-height: 1.5;
        }
        .info div {
            margin-bottom: 5px;
        }
        .label {
            display: inline-block;
            width: 160px;
            font-weight: bold;
        }
        .separator {
            display: inline-block;
            width: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>Hasil Konsultasi </h2>

    <div class="info">
        <div><span class="label">Nama</span><span class="separator">:</span> <?= esc($nama_pengguna) ?></div>
        <div><span class="label">Tanggal Konsultasi</span><span class="separator">:</span> <?= date('d F Y', strtotime($konsultasi['created_at'] ?? date('Y-m-d'))) ?></div>
        <div><span class="label">Hasil Diagnosis</span><span class="separator">:</span> <?= esc($penyakit['nama_penyakit']) ?></div>
        <div><span class="label">Persentase Keyakinan</span><span class="separator">:</span> <?= round(floatval($konsultasi['CF_total']) * 100, 2) ?>%</div>
    </div>

    <div class="section-title">Gejala yang anda jawab:</div>
    <?php if (!empty($detail) && !empty($gejala)): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th>Deskripsi Gejala</th>
                    <th style="width: 25%;">Nilai Keyakinan CF Anda</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detail as $index => $d): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= isset($gejala[$d['id_gejala']]) ? esc($gejala[$d['id_gejala']]) : 'Gejala tidak ditemukan'; ?></td>
                        <td><?= number_format($d['nilaiCF_pengguna'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="margin-top: 20px; text-align: justify;">
            <strong><em>Tidak ada gejala yang dipilih.</em></strong>
        </p>
    <?php endif; ?>
        <p style="margin-top: 20px; text-align: justify;">
            <strong><embed>Catatan: Jika mengalami kesakitan lebih dari seminggu (1 minggu), mohon melakukan pemeriksaan di rumah sakit terdekat untuk pemeriksaan endoskopi penyakit yang dialami oleh pasien.</embed></strong>

    <div class="footer">
        <p>Malang, <?= date('d F Y') ?></p>
        <p><em>Dibuat oleh sistem.</em></p>
    </div>

</body>
</html>