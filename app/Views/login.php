<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Sistem</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #007bff, #ffffff);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .login-card {
      background-color: #ffffff;
      max-width: 320px; /* Lebar lebih ramping */
      width: 100%;
      padding: 25px 30px; /* Sesuaikan padding agar lebih nyaman */
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .login-card h3 {
      font-weight: 700;
      font-size: 1.5rem;
    }

    .form-label {
      font-weight: 500;
    }

    .btn {
      font-weight: 500;
    }

    .text-center small {
      font-size: 0.875rem;
    }

    /* Media query untuk responsif */
    @media (max-width: 575px) {
      .login-card {
        max-width: 280px; /* Lebar lebih ramping di layar kecil */
        padding: 20px 25px; /* Padding lebih kecil di layar kecil */
      }

      .login-card h3 {
        font-size: 1.3rem;
      }
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h3 class="text-center mb-4">Login Sistem</h3>

    <?php if(session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('login/auth') ?>" method="post">
      <?= csrf_field() ?>
      
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required autofocus>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="d-grid mb-2">
        <button type="submit" class="btn btn-success">Login</button>
      </div>

      <div class="d-grid mb-3">
        <a href="<?= base_url('/') ?>" class="btn btn-outline-danger">Kembali ke Beranda</a>
      </div>

      <div class="text-center">
        <small>Belum punya akun? <a href="<?= base_url('/registrasi') ?>">Buat akun di sini</a></small>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>