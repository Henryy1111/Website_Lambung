<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <h3>Form Tambah Data Bobot CF</h3>

    <form action="<?= base_url('bobotcf/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label>Bobot CF</label>
            <input type="text" name="bobotCF" class="form-control">
        </div>
        <div class="mb-3">
            <label for="nilai" class="form-label">Nilai CF</label>
            <input type="text" name="nilaiCF" id="nilai" class="form-control" required placeholder="Harus seperti ini contohnya: 0,8">
            <div class="form-text">Masukkan nilai antara 0 dan 1 menggunakan koma. Contoh: 0,2 - 0,4 - 0,6 - 0,8 - 1,0</div>
        </div>
        <a href="<?= base_url('bobotcf') ?>" class="btn btn-danger">Batal</a>
        <button type="submit" class="btn btn-outline-success">Simpan</button>
    </form>
</div>

<?= $this->endSection() ?>