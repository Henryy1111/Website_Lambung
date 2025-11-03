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

    thead.table-blue th {
        background-color: #007bff;
        color: #fff;
        text-align: center;
    }

    td, th {
        text-align: justify !important;
        vertical-align: middle !important;
    }

    .form-check-input {
        margin-top: 0.3rem;
    }
</style>

<div class="container mt-5">
    <div class="card shadow-sm rounded">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Form Tambah Detail Rule untuk: <?= esc($rule['nama_penyakit']) ?></h5>
        </div>
        <div class="card-body">

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('detailrule/simpan') ?>" method="post">
                <input type="hidden" name="id_rule" value="<?= esc($rule['id_rule']) ?>">

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-blue">
                            <tr>
                                <th class="text-center">Pilih</th>
                                <th>Kode Gejala</th>
                                <th>Deskripsi Gejala</th>
                                <th>Nilai CF</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($gejalaList as $gejala): ?>
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input" name="gejala_ids[]" value="<?= esc($gejala['id_gejala']) ?>">
                                    </td>
                                    <td><?= esc($gejala['kode_gejala']) ?></td>
                                    <td><?= esc($gejala['deskripsi_gejala']) ?></td>
                                    <td>
                                        <select name="cf_values[<?= esc($gejala['id_gejala']) ?>]" class="form-select custom-select">
                                            <option value="">Pilih Nilai CF</option>
                                            <?php foreach ($bobotcfList as $bobot): ?>
                                                <option value="<?= esc($bobot['id_bobotCF']) ?>">
                                                    <?= esc($bobot['nilaiCF']) ?> - <?= esc($bobot['bobotCF']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="<?= base_url('detailrule/index/' . $rule['id_rule']) ?>" class="btn btn-outline-danger">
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