<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h3>Form Edit Seting Bobot CF</h3>

    <form action="<?= base_url('bobotcf/update/' . $bobotcf['id_bobotCF']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label>Bobot CF</label>
            <input type="text" name="bobotCF" class="form-control" value="<?= esc($bobotcf['bobotCF']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="nilai" class="form-label">Nilai CF</label>
            <input type="text" name="nilaiCF" id="nilai" class="form-control" value="<?= esc(str_replace('.', ',', $bobotcf['nilaiCF'])) ?>" required>
            <div class="form-text">Masukkan nilai antara 0 dan 1 menggunakan koma. Contoh: 0,2 - 0,4 - 0,6 - 0,8 - 1,0</div>
        </div>
        <a href="<?= base_url('bobotcf') ?>" class="btn btn-danger">Batal</a>
        <button type="submit" class="btn btn-outline-success">Simpan</button>
    </form>
</div>

<?= $this->endSection() ?>