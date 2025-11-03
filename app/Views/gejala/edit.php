<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h3>Form Edit Data Gejala</h3>

    <form action="<?= base_url('gejala/update/' . $gejala['id_gejala']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label>Kode Gejala</label>
            <input type="text" name="kode_gejala" class="form-control" value="<?= esc($gejala['kode_gejala']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi Gejala</label>
            <input type="text" name="deskripsi_gejala" class="form-control" value="<?= esc($gejala['deskripsi_gejala']) ?>" required>
        </div>
        <a href="<?= base_url('gejala') ?>" class="btn btn-danger">Batal</a>
        <button type="submit" class="btn btn-outline-success">Simpan</button>
    </form>
</div>

<?= $this->endSection() ?>