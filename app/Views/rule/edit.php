<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<style>
    .form-select.custom-select {
        border-radius: 20px;
        padding: 10px 16px;
        border: 1px solid #ced4da;
        background-color: #f9f9f9;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }
</style>

<div class="container mt-5">
    <div class="card shadow-sm rounded">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Form Edit Rule</h5>
        </div>

        <div class="card-body">
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('rule/update/' . $rule['id_rule']) ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="id_penyakit" class="form-label">Pilih Penyakit</label>
                    <select name="id_penyakit" id="id_penyakit" class="form-select custom-select" required>
                        <option value="">-- Pilih Penyakit --</option>
                        <?php foreach ($penyakitList as $p) : ?>
                            <option value="<?= esc($p['id_penyakit']) ?>" <?= $p['id_penyakit'] == $rule['id_penyakit'] ? 'selected' : '' ?>>
                                <?= esc($p['kode_penyakit']) ?> - <?= esc($p['nama_penyakit']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="<?= base_url('rule') ?>" class="btn btn-outline-danger">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
