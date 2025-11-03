<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Form Konsultasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .btn-jawaban.active {
            background-color: #0d6efd;
            color: white;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Form Pertanyaan Konsultasi</h2>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="alert alert-info">
        <strong>Keterangan:</strong> Pilih tingkat keyakinan Anda terhadap masing-masing gejala, dari "Tidak Pernah" hingga "Sangat Yakin".
    </div>

    <form id="formKonsultasi" action="<?= base_url('pasien/konsultasi/simpan') ?>" method="post" onsubmit="return validateForm()">
        <?php
        $jawabanOptions = [
            ['label' => 'Tidak Pernah', 'bobot' => 0],
            ['label' => 'Jarang Sekali', 'bobot' => 0.2],
            ['label' => 'Merasakan Sedikit', 'bobot' => 0.4],
            ['label' => 'Lumayan Ada', 'bobot' => 0.6],
            ['label' => 'Yakin Ada', 'bobot' => 0.8],
            ['label' => 'Sangat Yakin', 'bobot' => 1],
        ];
        ?>

        <?php if (!empty($gejala)) : ?>
            <?php $no = 1; ?>
            <?php foreach ($gejala as $g) : ?>
                <div class="mb-4 border rounded p-3">
                    <label class="form-label fw-bold">
                        <?= $no++ ?>. Apakah anda mengalami <span class="text-primary"><?= esc($g['deskripsi_gejala']) ?></span>?
                    </label>

                    <!-- Input hidden akan menyimpan nilai CF pengguna -->
                    <input type="hidden" name="gejala[<?= esc($g['id_gejala']) ?>]" id="nilaiCF_<?= $g['id_gejala'] ?>" value="-1">

                    <div class="d-flex flex-wrap gap-2 mt-2 btn-group" role="group" aria-label="Pilihan jawaban gejala">
                        <?php foreach ($jawabanOptions as $option) : ?>
                            <button type="button" class="btn btn-outline-primary btn-jawaban"
                                data-bobot="<?= esc($option['bobot']) ?>"
                                data-input-id="nilaiCF_<?= $g['id_gejala'] ?>">
                                <?= esc($option['label']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="d-flex justify-content-between mb-5">
                <a href="<?= base_url('home') ?>" class="btn btn-outline-danger">Kembali</a>
                <button type="submit" class="btn btn-success">Kirim Konsultasi</button>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Tidak ada data gejala tersedia.</div>
        <?php endif; ?>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.btn-jawaban').forEach(button => {
    button.addEventListener('click', function () {
        const inputId = this.getAttribute('data-input-id');
        const bobot = this.getAttribute('data-bobot');

        // Hapus active pada semua tombol dalam grup yang sama
        const btnGroup = this.parentElement;
        btnGroup.querySelectorAll('.btn-jawaban').forEach(btn => btn.classList.remove('active'));

        // Aktifkan tombol yang diklik
        this.classList.add('active');

        // Set nilai bobot ke input hidden
        document.getElementById(inputId).value = bobot;
    });
});

function validateForm() {
    const inputs = document.querySelectorAll('input[type="hidden"][id^="nilaiCF_"]');
    for (const input of inputs) {
        if (input.value == -1) {
            alert("Harap pilih jawaban untuk semua gejala.");
            return false;
        }
    }
    return true;
}
</script>
</body>
</html>