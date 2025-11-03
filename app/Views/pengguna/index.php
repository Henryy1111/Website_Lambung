<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<style>
    /* warna Tabel */
    .thead-gradient {
        background: linear-gradient(90deg, #0d6efd, #66b2ff);
        color: white;
    }

    /* baris tabel */
    .table tbody tr:hover {
        background-color: #f0f8ff;
    }

    /* kolom dan border tabel */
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

    /* card untuk isi tabel */
    .card {
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Pengguna</h3>
        <a href="<?= base_url('pengguna/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus"></i>Tambah Pengguna</a>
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
                            <th>Nama</th>
                            <th class="text-nowrap">Tanggal Lahir</th>
                            <th>Alamat</th>
                            <th class="text-nowrap">Jenis Kelamin</th>
                            <th>Username</th>
                            <th class="text-nowrap">Password</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pengguna)) : ?>
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data pengguna</td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; foreach ($pengguna as $row) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['nama_pengguna']) ?></td>
                                    <td><?= esc($row['tanggal_lahir']) ?></td>
                                    <td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= esc($row['alamat']) ?></td>
                                    <td><?= esc($row['jenis_kelamin']) ?></td>
                                    <td><?= esc($row['username']) ?></td>
                                    <td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?= esc($row['password']) ?>
                                    </td>
                                    <td><?= esc($row['role']) ?></td>
                                    <td class="text-nowrap">
                                        <a href="<?= base_url('pengguna/edit/' . $row['id_pengguna']) ?>" class="btn btn-sm btn-success mb-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="<?= base_url('pengguna/hapus/' . $row['id_pengguna']) ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">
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
            <a href="<?=base_url('/dashboard') ?>" class="btn btn-outline-danger">Kembali</a>
        </div>
</div>

<?= $this->endSection() ?>
