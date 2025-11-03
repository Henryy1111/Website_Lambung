<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Form Registrasi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #007bff, #ffffff);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 0;
    }

    .card-register {
      max-width: 900px;
      width: 100%;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.15);
      display: flex;
      flex-wrap: wrap;
    }

    .card-register .left {
      background: #007bff;
      color: white;
      padding: 30px;
      flex: 1 1 40%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    .card-register .right {
      background: white;
      padding: 30px;
      flex: 1 1 60%;
    }

    .form-control, .form-select {
      border-radius: 10px;
    }

    .btn-custom {
      border-radius: 10px;
    }

    @media (max-width: 768px) {
      .card-register {
        flex-direction: column;
      }

      .card-register .left, .card-register .right {
        flex: 1 1 100%;
      }

      .card-register .left {
        padding: 20px;
      }

      .card-register .right {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="card card-register">
    <!-- Panel Kiri -->
    <div class="left text-center">
      <h2>Selamat Datang!</h2>
      <p>Buat akun terlebih dahulu untuk mendapatkan akses fitur konsultasi.</p>
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="img-fluid mt-3" alt="Ilustrasi" style="max-height: 200px;">
    </div>

    <!-- Panel Kanan -->
    <div class="right">
      <h4 class="text-center mb-4">Form Registrasi Biodata Diri</h4>

      <!-- Notifikasi -->
      <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
      <?php endif; ?>

      <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
      <?php endif; ?>

      <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
              <li><?= $error ?></li>
            <?php endforeach ?>
          </ul>
        </div>
      <?php endif; ?>

      <!-- Form Registrasi Pengguna Baru -->
      <form action="<?= base_url('registrasi/simpan') ?>" method="post">
        <div class="row">
          <div class="mb-3 col-md-6">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_pengguna" class="form-control" required>
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="2" required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Jenis Kelamin</label>
          <select name="jenis_kelamin" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>

        <div class="row">
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
            <small class="text-muted">Minimal 4 karakter</small>
          </div>
        </div>

        <button type="submit" class="btn btn-success btn-custom w-100">Simpan</button>
        <a href="<?= base_url('/') ?>" class="btn btn-danger btn-custom w-100 mt-2">Batal</a>

        <div class="text-center mt-3">
          <small>Sudah punya akun? <a href="<?= base_url('/login') ?>">Login di sini</a></small>
        </div>
      </form>
    </div>
  </div>

</body>
</html>