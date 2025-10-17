<?php
// views/login.php
// Halaman Login “CinePam”
// - tampilkan pesan error/sukses via $_SESSION['flash']
// - form post ke AuthController (nanti kamu isi logic verifikasinya)

session_start();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']); // flash sekali tampil

// optional: isi value terakhir yang diinput (tanpa password)
$old_email = $_SESSION['old_email'] ?? '';
unset($_SESSION['old_email']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CinePam — Sign In</title>
  <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
  <div class="auth-wrap">

    <!-- Logo di kiri atas -->
    <div class="brand"><span>CinePam</span></div>

    <!-- Card -->
    <div class="auth-card" role="main" aria-labelledby="signinTitle">
      <h1 id="signinTitle" class="auth-title">Sign In</h1>

      <?php if ($flash): ?>
        <div class="flash <?= htmlspecialchars($flash['type'] ?? 'error') ?>">
          <?= htmlspecialchars($flash['message'] ?? '') ?>
        </div>
      <?php endif; ?>

      <form method="post" action="../controllers/AuthController.php?action=login" novalidate>
        <!-- Email / Mobile -->
        <div class="form-group">
          <label class="label" for="identity">Email</label>
          <input
            id="identity"
            name="identity"
            type="email"
            class="input"
            placeholder="email@example.com"
            value="<?= htmlspecialchars($old_email) ?>"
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
            autocomplete="current-password"
            required
          >
        </div>

        <button class="btn" type="submit">Sign In</button>

        <div class="helper" style="margin-top:16px">
          <a href="#" aria-label="Forgot Password">Forgot Password ?</a>
        </div>

        <div class="helper" style="margin-top:8px">
          <span>New to Cinepam ?</span>
          <a href="./register.php">Sign up Now ?</a>
        </div>
      </form>
    </div>
  </div>

  <!-- (opsional) Validasi ringkas di sisi klien -->
  <script>
    document.querySelector('form')?.addEventListener('submit', function(e){
      const id = document.getElementById('identity');
      const pw = document.getElementById('password');
      if(!id.value.trim() || !pw.value.trim()){
        e.preventDefault();
        alert('Mohon isi Email/Mobile dan Password.');
      }
    });
  </script>
</body>
</html>
