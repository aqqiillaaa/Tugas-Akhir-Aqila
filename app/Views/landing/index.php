<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'UPAPP') ?> | Sistem Manajemen Aset UPAPP</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Inter', sans-serif; }
    :root {
      --primary: #1e40af;
      --primary-light: #3b82f6;
      --dark: #0f172a;
    }
    body { background: #fff; }

    /* Navbar */
    .navbar { background: rgba(255,255,255,.95); backdrop-filter: blur(10px); box-shadow: 0 1px 20px rgba(0,0,0,.08); }
    .navbar-brand { font-weight: 700; color: var(--primary) !important; font-size: 1.2rem; }
    .nav-link { color: #475569 !important; font-weight: 500; font-size: .9rem; }
    .nav-link:hover { color: var(--primary) !important; }

    /* Hero */
    .hero {
      background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1e40af 100%);
      min-height: 100vh;
      display: flex; align-items: center;
      position: relative; overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='28'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .hero-title { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; color: #fff; line-height: 1.15; }
    .hero-sub { color: #93c5fd; font-size: 1.1rem; line-height: 1.7; }
    .hero-badge { background: rgba(59,130,246,.2); border: 1px solid rgba(59,130,246,.4); color: #93c5fd; border-radius: 50px; padding: .3rem .9rem; font-size: .8rem; display: inline-block; margin-bottom: 1.5rem; }

    /* Stats */
    .stat-hero { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); border-radius: 12px; padding: 1.25rem; text-align: center; }
    .stat-hero .num { font-size: 2rem; font-weight: 700; color: #fff; }
    .stat-hero .lbl { color: #93c5fd; font-size: .8rem; }

    /* Sections */
    section { padding: 5rem 0; }
    .section-title { font-size: 2rem; font-weight: 700; color: var(--dark); }
    .section-sub { color: #64748b; font-size: 1rem; }

    /* Fitur card */
    .feature-card { border: 1px solid #e2e8f0; border-radius: 16px; padding: 2rem; transition: all .3s; }
    .feature-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,.08); border-color: #bfdbfe; }
    .feature-icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin-bottom: 1rem; }

    /* Alur */
    .step-card { background: #f8fafc; border-radius: 12px; padding: 1.5rem; position: relative; }
    .step-num { width: 40px; height: 40px; border-radius: 50%; background: var(--primary); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .9rem; flex-shrink: 0; }

    /* Footer */
    footer { background: var(--dark); color: #94a3b8; }
    footer a { color: #94a3b8; text-decoration: none; }
    footer a:hover { color: #fff; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('/') ?>">
      <i class="fas fa-tools me-2"></i>UPAPP
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-center gap-1">
        <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Sistem</a></li>
        <li class="nav-item"><a class="nav-link" href="#alur">Alur Pelaporan</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
        <li class="nav-item ms-2">
          <a class="btn btn-primary btn-sm px-4" href="<?= base_url('login') ?>">
            <i class="fas fa-sign-in-alt me-1"></i>Login
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero" id="beranda">
  <div class="container position-relative">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <span class="hero-badge"><i class="fas fa-shield-alt me-1"></i>Sistem Terintegrasi UPAPP</span>
        <h1 class="hero-title">Sistem Manajemen Aset &amp; Pelaporan Kerusakan</h1>
        <p class="hero-sub mt-3 mb-4">Platform digital terpadu untuk membantu Unit Penunjang Akademik Perawatan dan Perbaikan dalam mengelola aset, menerima laporan kerusakan, dan memantau proses perbaikan secara real-time.</p>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= base_url('login') ?>" class="btn btn-light fw-semibold px-4 py-2">
            <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
          </a>
          <a href="#alur" class="btn btn-outline-light fw-semibold px-4 py-2">
            <i class="fas fa-play-circle me-2"></i>Lihat Cara Kerja
          </a>
        </div>
        <!-- Stats row -->
        <div class="row g-3 mt-4">
          <div class="col-6 col-md-3">
            <div class="stat-hero">
              <div class="num"><?= $total_lokasi ?? 0 ?></div>
              <div class="lbl">Lokasi</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-hero">
              <div class="num"><?= $total_teknisi ?? 0 ?></div>
              <div class="lbl">Teknisi</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-hero">
              <div class="num"><?= $total_laporan ?? 0 ?></div>
              <div class="lbl">Laporan</div>
            </div>
          </div>
          </div>
           </div>
         
         
       
   
      <!-- Kanan -->
<div class="col-lg-5 text-center mt-5 mt-lg-0">
  <img 
    src="<?= base_url('assets/img/logo.png') ?>" 
    alt="Logo UPAPP"
    class="img-fluid"
    style="
      max-width: 420px;
      width: 100%;
      filter: drop-shadow(0 10px 30px rgba(0,0,0,.35));
      
    "
  >
</div>
</div>

<style>
@keyframes float{
  0%{
    transform: translateY(0px);
  }
  50%{
    transform: translateY(-10px);
  }
  100%{
    transform: translateY(0px);
  }
}
</style>
    </div>
  </div>
</section>

<!-- Tentang -->
<section id="tentang" style="background:#f8fafc;">
  <div class="container">
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-7">
        <h2 class="section-title">Apa itu UPAPP?</h2>
        <p class="section-sub mt-3">UPAPP adalah sistem manajemen aset dan pelaporan kerusakan yang dikembangkan khusus untuk Unit Penunjang Akademik Perawatan dan Perbaikan kampus, memudahkan pengelolaan aset dan koordinasi perbaikan.</p>
      </div>
    </div>
         
      </div>
    </div>
  </div>
</section>


<!-- Alur Pelaporan -->
<section id="alur" style="background:#f8fafc;">
  <div class="container">
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-7">
        <h2 class="section-title">Bagaimana Cara Kerjanya?</h2>
        <p class="section-sub mt-2">Proses dari laporan masuk hingga perbaikan selesai</p>
      </div>
    </div>
    <div class="row g-3">
      <?php
        $steps = [
          [1,'Pelapor Login','Pelapor masuk ke sistem menggunakan akun yang terdaftar.'],
          [2,'Buat Laporan','Pilih lokasi, unit, aset, isi deskripsi kerusakan dan upload foto.'],
          [3,'Tiket Otomatis','Sistem membuat nomor tiket unik secara otomatis.'],
          [4,'Verifikasi Admin','Admin memverifikasi laporan dan menentukan prioritas.'],
          [5,'Penugasan Teknisi','Admin menugaskan teknisi yang bertanggung jawab.'],
          [6,'Proses Perbaikan','Teknisi mulai bekerja, update progress, catat penggunaan stok.'],
          [7,'Dokumentasi','Teknisi upload foto sebelum dan sesudah perbaikan.'],
          [8,'Selesai','Status laporan berubah selesai, pelapor menerima notifikasi.'],
        ];
      ?>
      <?php foreach ($steps as [$num, $judul, $desc]): ?>
      <div class="col-md-6 col-lg-3">
        <div class="step-card h-100">
          <div class="d-flex align-items-start gap-3">
            <div class="step-num"><?= $num ?></div>
            <div>
              <h6 class="fw-600 mb-1"><?= $judul ?></h6>
              <p class="text-muted small mb-0"><?= $desc ?></p>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section id="kontak" style="background:linear-gradient(135deg,#1e3a8a,#1e40af);">
  <div class="container py-5">

    <div class="text-center mb-5">
      <h2 class="text-white fw-bold mb-3">Kontak & Alamat</h2>
      <p class="text-white opacity-75 mb-0">
        Informasi kontak Unit Penunjang Akademik Perawatan dan Perbaikan
      </p>
    </div>

    <div class="row g-4 justify-content-center text-center">

      <!-- Alamat -->
      <div class="col-md-4">
        <div class="p-4 h-100 rounded-4"
          style="background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.15);">

          <div class="mb-3 mx-auto"
            style="width:55px;height:55px;background:rgba(255,255,255,.12);
            border-radius:14px;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-map-marker-alt text-white fs-4"></i>
          </div>

          <h5 class="text-white fw-semibold mb-3">Alamat</h5>

          <p class="text-white opacity-75 mb-0">
            Jl. Srijaya Negara Bukit Besar,<br>
            Palembang, Sumatera Selatan<br><br>

            Kode Pos: 30139
          </p>
        </div>
      </div>

      <!-- Kontak -->
      <div class="col-md-4">
        <div class="p-4 h-100 rounded-4"
          style="background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.15);">

          <div class="mb-3 mx-auto"
            style="width:55px;height:55px;background:rgba(255,255,255,.12);
            border-radius:14px;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-phone-alt text-white fs-4"></i>
          </div>

          <h5 class="text-white fw-semibold mb-3">Kontak</h5>

          <p class="text-white opacity-75 mb-2">
            <i class="fas fa-phone me-2"></i>(0711) 353414
          </p>

          <p class="text-white opacity-75 mb-2">
            <i class="fas fa-fax me-2"></i>(0711) 355918
          </p>

          <p class="text-white opacity-75 mb-0">
            <i class="fas fa-envelope me-2"></i>upttp@polsri.ac.id
          </p>
        </div>
      </div>

      <!-- Sosial Media -->
      <div class="col-md-4">
        <div class="p-4 h-100 rounded-4"
          style="background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.15);">

          <div class="mb-3 mx-auto"
            style="width:55px;height:55px;background:rgba(255,255,255,.12);
            border-radius:14px;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-hashtag text-white fs-4"></i>
          </div>

          <h5 class="text-white fw-semibold mb-3">Sosial Media</h5>

          <p class="text-white opacity-75 mb-2">
            <i class="fab fa-instagram me-2"></i>polsriofficial
          </p>

          <p class="text-white opacity-75 mb-0">
            <i class="fab fa-facebook me-2"></i>polsriofficial
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Footer -->
<footer class="py-4">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <strong class="text-white"><i class="fas fa-tools me-2" style="color:#3b82f6;"></i>UPAPP</strong>
        <p class="small mt-1 mb-0">Sistem Manajemen Aset dan Pelaporan Kerusakan</p>
      </div>
      <div class="col-md-6 text-md-end">
        <small>&copy; <?= date('Y') ?> UPAPP. All rights reserved.</small>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
