<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h3>Form Edit Data Penyakit</h3>

    <form action="<?= base_url('penyakit/update/' . $penyakit['id_penyakit']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label>Kode Penyakit</label>
            <input type="text" name="kode_penyakit" class="form-control" value="<?= esc($penyakit['kode_penyakit']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Nama Penyakit</label>
            <input type="text" name="nama_penyakit" class="form-control" value="<?= esc($penyakit['nama_penyakit']) ?>" required>
        </div>
        <a href="<?= base_url('penyakit') ?>" class="btn btn-danger">Batal</a>
        <button type="submit" class="btn btn-outline-success">Simpan</button>
    </form>
</div>

<?= $this->endSection() ?>
