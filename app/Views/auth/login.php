<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Sistem Manajemen Aset UPAPP</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { font-family: 'Inter', sans-serif; }
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #1e40af 100%);
      display: flex; align-items: center; justify-content: center;
    }
    .login-card {
      width: 100%; max-width: 420px;
      background: #fff;
      border-radius: 20px;
      padding: 2.5rem 2rem;
      box-shadow: 0 25px 50px rgba(0,0,0,.3);
    }
    .login-logo {
      width: 56px; height: 56px;
      border-radius: 14px;
      background: #1e40af;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 1rem;
    }
    .form-control { border-radius: 10px; padding: .65rem 1rem; border: 1.5px solid #e2e8f0; font-size: .9rem; }
    .form-control:focus { border-color: #1e40af; box-shadow: 0 0 0 3px rgba(30,64,175,.1); }
    .btn-login { background: #1e40af; border: none; border-radius: 10px; padding: .7rem; font-weight: 600; font-size: .95rem; width: 100%; }
    .btn-login:hover { background: #1e3a8a; }
    .input-group-text { border-radius: 10px 0 0 10px; background: #f8fafc; border: 1.5px solid #e2e8f0; border-right: none; color: #64748b; }
    .form-control.with-icon { border-left: none; border-radius: 0 10px 10px 0; }
    .form-label { font-size: .875rem; font-weight: 500; color: #374151; }
  </style>
</head>
<body>
<div class="login-card">
  <div class="login-logo">
    <i class="fas fa-tools text-white fs-4"></i>
  </div>
  <h4 class="text-center fw-700 mb-1">Selamat Datang</h4>
  <p class="text-center text-muted small mb-4">Masuk ke Sistem Manajemen Aset UPAPP</p>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger rounded-3 py-2 px-3 mb-3" style="font-size:.875rem;">
      <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
    </div>
  <?php endif; ?>

  <form action="<?= base_url('login') ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
        <input type="email" name="email" class="form-control with-icon" placeholder="email@upapp.ac.id"
               value="<?= old('email') ?>" required autofocus>
      </div>
    </div>
    <div class="mb-4">
      <label class="form-label">Password</label>
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-lock"></i></span>
        <input type="password" name="password" id="password" class="form-control with-icon" placeholder="••••••••" required>
        <button type="button" class="btn btn-outline-secondary border-start-0" style="border-radius:0 10px 10px 0;border:1.5px solid #e2e8f0;border-left:none;" onclick="togglePwd()">
          <i class="fas fa-eye" id="eyeIcon"></i>
        </button>
      </div>
    </div>
    <button type="submit" class="btn btn-login text-white">
      <i class="fas fa-sign-in-alt me-2"></i>Masuk
    </button>
  </form>

  <hr class="my-4">
  <div class="text-center">
    <small class="text-muted">Kembali ke <a href="<?= base_url('/') ?>" class="text-primary fw-500">Halaman Utama</a></small>
  </div>

  

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
  function togglePwd() {
    const pwd  = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pwd.type === 'password') {
      pwd.type = 'text';
      icon.classList.replace('fa-eye','fa-eye-slash');
    } else {
      pwd.type = 'password';
      icon.classList.replace('fa-eye-slash','fa-eye');
    }
  }
</script>
</body>
</html>
