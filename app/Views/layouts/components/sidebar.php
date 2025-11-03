<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - BrandS -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard') ?>">
        <div class="sidebar-brand-icon">
           <i class="fas fa-fw fa-hospital"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Penyakit Lambung</div>
    </a>
    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Dashboard Klinik -->
    <li class="nav-item active">
        <a class="nav-link" href="<?= base_url('dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard Lambung</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">
    <!-- Data Pengguna -->
    <?php if (session()->get('role') === 'admin'): ?>
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('pengguna') ?>">
            <i class="fas fa-fw fa-user"></i>
            <span>Setup Data Pengguna</span>
        </a>
    </li>
    <?php endif; ?>

    <!-- Data Penyakit -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('penyakit') ?>">
            <i class="fas fa-fw fa-notes-medical"></i>
            <span>Setup Data Penyakit</span>
        </a>
    </li>

    <!-- Data Gejala -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('gejala') ?>">
            <i class="fas fa-fw fa-stethoscope"></i>
            <span>Setup Data Gejala</span>
        </a>
    </li>

    <!-- Data Rule (Aturan) -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('rule') ?>">
            <i class="fas fa-fw fa-heartbeat"></i>
            <span>Seting Data Rule (Aturan)</span>
        </a>
    </li>

    <!-- Detail Rule -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('detailrule/pilihrule') ?>">
            <i class="fas fa-fw fa-list-alt"></i>
            <span>Seting Detail Rule</span>
        </a>
    </li>

    <!-- Seting Bobot CF -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('bobotcf') ?>">
            <i class="fas fa-fw fa-medkit"></i>
            <span>Seting Bobot CF</span>
        </a>
    </li>

    <!-- Konsultasi -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('konsultasi') ?>">
            <i class="fas fa-fw fa-tasks"></i>
            <span>Konsultasi</span>
        </a>
    </li>

    <!-- Detail Konsultasi -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('detailkonsultasi') ?>">
            <i class="fas fa-fw fa-file-alt"></i>
            <span>Detail Konsultasi</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>