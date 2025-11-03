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
        <h3>Data Bobot CF</h3>
        <a href="<?= base_url('bobotcf/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Bobot CF
        </a>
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
                <table class="table table-striped align-middle">
                    <thead class="thead-gradient text-center">
                        <tr>
                            <th>No</th>
                            <th>Bobot CF</th>
                            <th>Nilai CF</th>
                            <th class="text-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bobotcf)) : ?>
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada data bobot CF</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($bobotcf as $row) : ?>
                                <tr>
                                    <td class="text-nowrap text-center"><?= $no++ ?></td>
                                    <td class="text-nowrap text-justify"><?= esc($row['bobotCF']) ?></td>
                                    <td class="text-nowrap text-justify"><?= esc($row['nilaiCF']) ?></td>
                                    <td class="text-nowrap text-center">
                                        <a href="<?= base_url('bobotcf/edit/' . $row['id_bobotCF']) ?>" class="btn btn-sm btn-success mb-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="<?= base_url('bobotcf/hapus/' . $row['id_bobotCF']) ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Yakin ingin menghapus seting bobot CF ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <a href="<?= base_url('/dashboard') ?>" class="btn btn-outline-danger">Kembali</a>
    </div>
</div>

<?= $this->endSection() ?>