<?php if(session()->getFlashdata('success')): ?>
  <p style="color: green"><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rumah Sakit Bokor Turen</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,700&display=swap" rel="stylesheet" />
  <style>
    .navbar {
      border-bottom: 8px solid #007bff;
      background-color: #ffffff !important;
    }
    .navbar-nav .nav-link {
      color: #000000 !important;
      font-weight: 500;
    }
    .navbar-nav .nav-link:hover {
      color: #007bff !important;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="<?= base_url('images/logo.png') ?>" width="147" alt="Logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('/') ?>">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('/pasien/konsultasi/form') ?>">Konsultasi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#tentang">Tentang Kami</a>
        </li>

        <!-- Tambahkan ini: jika sudah login, tampilkan tombol Logout -->
        <?php if(session()->get('logged_in')): ?>
          <li class="nav-item">
            <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" class="btn btn-danger">Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a href="<?= base_url('login') ?>" class="btn btn-outline-primary btn-sm">Login</a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('/registrasi') ?>" class="btn btn-primary btn-sm">Registrasi</a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h1 class="mb-4">Cek Penyakit Lambung!</h1>
        <p class="text-justify">
          Sistem pakar deteksi berbasis website untuk mendeteksi penyakit jenis lambung menggunakan sistem pakar dengan metode forward chaining dan certainty factor. Jawab pertanyaan dan lihat hasil diagnosis Anda.
        </p>
        <a href="<?= base_url('/pasien/konsultasi/form') ?>" class="btn btn-outline-danger">Mulai Konsultasi!</a>
      </div>
      <div class="col-md-6 d-none d-sm-block">
        <img src="<?= base_url('images/hero2.gif') ?>" class="img-fluid" alt="Ilustrasi">
      </div>
    </div>
  </div>
</section>

<!-- Alur Kerja -->
<section id="alur" class="py-5" style="background: linear-gradient(135deg, #007bff, #ffffff);">
  <div class="container">
    <h2 class="text-center fw-bold text-white mb-5">Alur Kerja Sistem Deteksi Dini Penyakit Lambung</h2>
    <div class="row g-4">
      <div class="col-md-4 d-flex">
        <div class="card text-center shadow-sm w-100 h-100">
          <img src="<?= base_url('images/hero3.gif') ?>" class="card-img-top" alt="Login">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Login</h5>
            <p class="card-text flex-grow-1">
              Login terlebih dahulu atau jika belum ada akun maka buat akun terlebih dahulu untuk memulai konsultasi.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4 d-flex">
        <div class="card text-center shadow-sm w-100 h-100">
          <img src="<?= base_url('images/hero4.gif') ?>" class="card-img-top" alt="Tes">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Pertanyaan Gejala</h5>
            <p class="card-text flex-grow-1">
              Jawab pertanyaan gejala yang akan diberikan oleh sistem untuk memulai konsultasi.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-4 d-flex">
        <div class="card text-center shadow-sm w-100 h-100">
          <img src="<?= base_url('images/hero5.gif') ?>" class="card-img-top" alt="Hasil">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">Hasil Konsultasi</h5>
            <p class="card-text flex-grow-1">
              Lihat hasil konsultasi dari diagnosis oleh sistem dalam menentukan jenis penyakit lambung.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Tentang Klinik -->
<section id="tentang" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Tentang Rumah Sakit Bala Keselamatan "Bokor" Turen</h2>
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card shadow-lg mx-auto">
          <img src="<?= base_url('images/instansi.jpg') ?>" class="card-img-top img-fluid rounded" alt="Foto Instansi" style="height: 400px; object-fit: cover;">
          <div class="card-body text-center">
            <p class="card-text lead text-justify">
              Rumah sakit kami berlokasi di <strong>Jl. Jendral Ahmad Yani No. 91 Turen - 65175</strong>. Rumah sakit kami memberikan layanan yang terbaik untuk masyarakat dan memberikan dukungan terhadap fasilitas layanan kesehatan Anda dengan secara sebaik mungkin. Rumah sakit kami <strong>menerima BPJS</strong> untuk masyarakat. Silahkan berkunjung ke rumah sakit kami untuk memeriksa keluhan penyakit yang Anda alami dengan bersama. 
            </p>
            <hr>
            <h5 class="mt-4 mb-2 font-weight-bold text-center">Jam Operasional</h5>
            <p class="mb-0 font-weight-bold text-center">Senin – Jumat:</p>
            <p class="mb-1 text-center">08.30 – 12.00 WIB (Buka)</p>
            <p class="mb-1 text-muted text-center">12.00 – 15.00 WIB (Tutup Istirahat)</p>
            <p class="mb-3 text-center">15.00 – 19.00 WIB (Buka Kembali)</p>
            <p class="mb-0 font-weight-bold text-danger text-center">Sabtu & Minggu: Libur</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Lokasi Rumah Sakit -->
<section id="lokasi" class="py-5" style="background: linear-gradient(135deg, #007bff, #ffffff);">
  <div class="container">
    <h2 class="text-center fw-bold text-white mb-4">Lokasi Rumah Sakit</h2>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow">
          <div class="card-body p-0">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3949.3280522297823!2d112.69726407412706!3d-8.169667181872738!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd61f4fa3822613%3A0xea78f5e7e4eb47bf!2sRSU.%20Bokor%20Turen!5e0!3m2!1sen!2sid!4v1753097542089!5m2!1sen!2sid"
              width="100%" 
              height="400" 
              style="border:0;" 
              allowfullscreen 
              loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Kontak -->
<section id="kontak" class="py-5 bg-light">
  <div class="container text-center">
    <h4 class="text-center fw-bold mb-4">Hubungi Kami</h4>
    <small>Email: rsbokorturen@gmail.com | Telp: (0341) 824453</small>
  </div>
</section>

<!-- Modal Logout Ketika Pasien Login -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="logoutModalLabel">Pesan Peringatan Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">Tekan "logout" ketika mau melakukan keluar dari sistem ini!</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Batal</button>
        <a href="<?= base_url('logout') ?>" class="btn btn-primary">Logout</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>