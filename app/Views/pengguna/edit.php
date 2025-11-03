<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h3>Form Edit Data Pengguna</h3>

    <form action="<?= base_url('pengguna/update/' . $pengguna['id_pengguna']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama_pengguna" class="form-control" value="<?= esc($pengguna['nama_pengguna']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" value="<?= esc($pengguna['tanggal_lahir']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?= esc($pengguna['alamat']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="Laki-laki" <?= $pengguna['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $pengguna['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="<?= esc($pengguna['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Password (Kosongkan jika tidak ingin ubah)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="pasien" <?= $pengguna['role'] === 'pasien' ? 'selected' : '' ?>>Pasien</option>
                <option value="pakar" <?= $pengguna['role'] === 'pakar' ? 'selected' : '' ?>>Pakar</option>
                <option value="admin" <?= $pengguna['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>

        <button type="submit" class="btn btn-outline-success">Edit</button>
        <a href="<?= base_url('pengguna') ?>" class="btn btn-danger">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
