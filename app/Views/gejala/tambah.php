<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h3>Form Tambah Data Gejala</h3>

    <form action="<?= base_url('gejala/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label>Kode Gejala</label>
            <input type="text" name="kode_gejala" class="form-control" required placeholder="Kode gejala penyakit lambung harus: GPL">
        </div>
        <div class="mb-3">
            <label>deskripsi_gejala</label>
            <input type="text" name="deskripsi_gejala" class="form-control" required>
        </div>
        <a href="<?= base_url('gejala') ?>" class="btn btn-danger">Batal</a>
        <button type="submit" class="btn btn-outline-success">Simpan</button>
    </form>
</div>

<?= $this->endSection() ?>