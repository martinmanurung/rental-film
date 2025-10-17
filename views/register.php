<?php
// views/register.php
session_start();
$flash = $_SESSION['flash'] ?? null;      // bisa dipakai untuk pesan validasi server
unset($_SESSION['flash']);

$old = $_SESSION['old_register'] ?? [];    // sticky form optional
unset($_SESSION['old_register']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CinePam — Register</title>
  <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
  <div class="auth-wrap">
    <div class="brand">CinePam</div>

    <div class="auth-card" role="main" aria-labelledby="registerTitle">
      <h1 id="registerTitle" class="auth-title">Daftar Akun Baru</h1>

      <?php if ($flash): ?>
        <div class="flash <?= htmlspecialchars($flash['type'] ?? 'error') ?>">
          <?= htmlspecialchars($flash['message'] ?? '') ?>
        </div>
      <?php endif; ?>

      <form method="post" action="../controllers/AuthController.php?action=register" novalidate>
        <!-- Name -->
        <div class="form-group">
          <label class="label" for="name">Your Name</label>
          <input
            id="name"
            name="name"
            type="text"
            class="input"
            placeholder="Your Name"
            value="<?= htmlspecialchars($old['name'] ?? '') ?>"
            autocomplete="name"
            required
          >
        </div>

        <!-- Email / Mobile -->
        <div class="form-group">
          <label class="label" for="identity">Email</label>
          <input
            id="identity"
            name="identity"
            type="email"
            class="input"
            placeholder="Email@example.com"
            value="<?= htmlspecialchars($old['identity'] ?? '') ?>"
            autocomplete="username"
            required
          >
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="label" for="password">Password</label>
          <input
            id="password"
            name="password"
            type="password"
            class="input"
            placeholder="Password"
            autocomplete="new-password"
            required
          >
        </div>

        <button class="btn" type="submit">Daftar Sekarang</button>

        <div class="helper" style="margin-top:18px">
          <span>Sudah Punya akun ?</span>
          <a href="./login.php">Sign in Now</a>
        </div>
      </form>
    </div>
  </div>

  <script>
    // validasi ringan di sisi klien (opsional)
    document.querySelector('form')?.addEventListener('submit', function(e){
      const n = document.getElementById('name');
      const id = document.getElementById('identity');
      const pw = document.getElementById('password');
      if(!n.value.trim() || !id.value.trim() || !pw.value.trim()){
        e.preventDefault();
        alert('Nama, Email/No HP, dan Password wajib diisi.');
      }
    });
  </script>
</body>
</html>
