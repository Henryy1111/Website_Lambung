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
            <h5 class="mb-0">Edit Detail Rule</h5>
        </div>

        <div class="card-body">
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('detailrule/update/' . $detail['id_detail_rule']) ?>" method="post">
                <input type="hidden" name="id_detail_rule" value="<?= $detail['id_detail_rule'] ?>">

                <div class="form-group">
                    <label for="id_gejala" class="form-label">Gejala</label>
                    <select name="id_gejala" id="id_gejala" class="form-select custom-select" required>
                        <option value="">-- Pilih Gejala --</option>
                        <?php foreach ($gejalaList as $gejala): ?>
                            <option value="<?= $gejala['id_gejala'] ?>"
                                <?= $gejala['id_gejala'] == $detail['id_gejala'] ? 'selected' : '' ?>>
                                <?= $gejala['kode_gejala'] ?> - <?= $gejala['deskripsi_gejala'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_bobotCF" class="form-label">Nilai CF</label>
                    <select name="id_bobotCF" id="id_bobotCF" class="form-select custom-select" required>
                        <option value="">-- Pilih Bobot CF --</option>
                        <?php foreach ($bobotcfList as $bobot): ?>
                            <option value="<?= $bobot['id_bobotCF'] ?>"
                                <?= $bobot['id_bobotCF'] == $detail['id_bobotCF'] ? 'selected' : '' ?>>
                                <?= $bobot['nilaiCF'] ?> - <?= $bobot['bobotCF'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="<?= base_url('detailrule/index/' . $detail['id_rule']) ?>" class="btn btn-outline-danger">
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
