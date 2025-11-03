<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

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
    .text-justify {
        text-align: justify;
    }
</style>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Pilih Rule Untuk Melihat Detail</h3>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle text-center">
                    <thead class="thead-gradient">
                        <tr>
                            <th>No</th>
                            <th>Nama Penyakit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rules)) : ?>
                            <tr>
                                <td colspan="3" class="text-muted">Belum ada data rule.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($rules as $rule): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="text-start text-justify"><?= esc($rule['nama_penyakit']) ?></td>
                                    <td>
                                        <a href="<?= base_url('detailrule/index/' . $rule['id_rule']) ?>" class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i> Lihat Detail Rule
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <div class="mt-4 d-flex justify-content-end">
        <a href="<?= base_url('dashboard') ?>" class="btn btn-danger">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<?= $this->endSection() ?>