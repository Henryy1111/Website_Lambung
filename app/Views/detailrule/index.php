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
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>
            Detail Rule Penyakit:
            <?= isset($rule['nama_penyakit']) ? esc($rule['nama_penyakit']) : '<span class="text-muted">Semua Data</span>' ?>
        </h3>
        <div>
            <?php if (isset($rule['id_rule'])): ?>
                <a href="<?= base_url('detailrule/pilihrule') ?>" class="btn btn-outline-danger me-2">
                    <i class="bi bi-arrow-left"></i>Kembali
                </a>
                <a href="<?= base_url('detailrule/tambah/' . $rule['id_rule']) ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Detail Rule</a>

            <?php else: ?>
                <a href="<?= base_url('detailrule/tambah') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Detail Rule
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle text-center">
                    <thead class="thead-gradient">
                        <tr>
                            <th>No</th>
                            <th>ID Rule</th>
                            <th>Gejala</th>
                            <th>Nilai CF</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($details)) : ?>
                            <tr>
                                <td colspan="5" class="text-muted">Belum ada data detail rule.</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($details as $detail) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($detail['id_rule']) ?></td>
                                    <td><?= esc($detail['kode_gejala']) ?> - <?= esc($detail['deskripsi_gejala']) ?></td>
                                    <td><?= esc($detail['nilaiCF']) ?></td>
                                    <td>
                                        <a href="<?= base_url('detailrule/edit/' . $detail['id_detail_rule']) ?>" class="btn btn-success btn-sm me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="<?= base_url('detailrule/hapus/' . $detail['id_detail_rule']) ?>"
                                           onclick="return confirm('Yakin ingin menghapus detail rule ini?')"
                                           class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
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
</div>

<?= $this->endSection() ?>