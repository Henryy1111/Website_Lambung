<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .thead-gradient {
        background: linear-gradient(90deg, #0d6efd, #66b2ff);
        color: white;
    }
    .table tbody tr:hover {
        background-color: #f0f8ff;
    }
    .table td, .table th {
        vertical-align: middle;
        border: 1px solid #dee2e6;
    }
    .table td {
        background-color: white;
    }
    .table th {
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    select.form-select {
        font-family: inherit;
        font-size: 1rem;
        font-weight: 600;
        margin-left: 8px;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Konsultasi</h3>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-danger">
            <i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- Tabel Konsultasi -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="thead-gradient text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Nama Penyakit</th>
                            <th>Tanggal Konsultasi</th>
                            <th>CF Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($konsultasi)) : ?>
                            <tr><td colspan="6" class="text-center">Tidak ada data konsultasi</td></tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($konsultasi as $row) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['nama_pengguna']) ?></td>
                                    <td><?= esc($row['nama_penyakit']) ?></td>
                                    <td><?= esc($row['tanggal_konsultasi']) ?></td>
                                    <td><?= number_format($row['CF_total'] * 100, 2) ?>%</td>
                                    <td>
                                        <form action="<?= base_url('konsultasi/hapus/' . $row['id_konsultasi']) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

   <!-- Grafik -->
    <div class="card mb-4 mt-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <div>Grafik Konsultasi Berdasarkan Penyakit (<?= $tahunAktif ?>)</div>
            <form method="get" action="" class="d-flex align-items-center">
                <label for="tahun" class="me-2 mb-0 fw-bold text-white">Tahun:</label>
                <select name="tahun" id="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($tahunList as $tahun): ?>
                        <option value="<?= $tahun['tahun'] ?>" <?= $tahun['tahun'] == $tahunAktif ? 'selected' : '' ?>>
                            <?= $tahun['tahun'] ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </form>
        </div>
        <div class="card-body">
            <canvas id="penyakitChart" height="100"></canvas>
        </div>
    </div>
</div>

<!-- Chart Script -->
<script>
    const ctx = document.getElementById('penyakitChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= $labels ?>,
            datasets: [{
                label: 'Persentase Konsultasi (%)',
                data: <?= $values ?>,
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        stepSize: 10,
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + '%';
                        }
                    }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>