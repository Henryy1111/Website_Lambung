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

    .floating-back-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 999;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Rule Penyakit</h3>
        <a href="<?= base_url('rule/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Rule
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="thead-gradient text-center">
                        <tr>
                            <th>ID Rule</th>
                            <th>Nama Penyakit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rules)) : ?>
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada data rule</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($rules as $rule): ?>
                                <tr>
                                    <td class="text-center"><?= esc($rule['id_rule']) ?></td>
                                    <td><?= esc($rule['nama_penyakit']) ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('rule/edit/' . $rule['id_rule']) ?>" 
                                           class="btn btn-success btn-sm me-2" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        <a href="<?= base_url('rule/hapus/' . $rule['id_rule']) ?>" 
                                           onclick="return confirm('Yakin ingin menghapus rule ini?')" 
                                           class="btn btn-danger btn-sm me-2" 
                                           title="Hapus">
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