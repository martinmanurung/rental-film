<?php
/**
 * AuthController.php
 * Route: controllers/AuthController.php?action=register|login|logout
 */

declare(strict_types=1);

/* ===== 1) Session boot (lebih aman) ===== */
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params([
  'lifetime' => 0,
  'path'     => '/',
  'secure'   => $https,
  'httponly' => true,
  'samesite' => 'Lax',
]);
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/* ===== 2) DB connection ===== */
require_once __DIR__ . '/../includes/config.php'; // $conn (mysqli)
if (!isset($conn) || !($conn instanceof mysqli)) {
  http_response_code(500);
  exit('Database connection not found.');
}

/* ===== 3) Helper kecil ===== */
function flash(string $type, string $message): void {
  $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function back(string $path): void {
  header("Location: {$path}");
  exit;
}
function is_email(string $v): bool {
  return (bool) filter_var($v, FILTER_VALIDATE_EMAIL);
}
function clean(string $s): string {
  return trim($s);
}

/* ===== 4) Router ===== */
$action = $_GET['action'] ?? '';
switch ($action) {
  case 'register': handle_register($conn); break;
  case 'login':    handle_login($conn);    break;
  case 'logout':   handle_logout();        break;
  default:
    // default arahkan ke login
    back('../views/login.php');
}

/* ===== 5) Handlers ===== */

/**
 * Register user baru.
 * Expect POST: name, identity (email/noHP), password
 */
function handle_register(mysqli $conn): void {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') back('../views/register.php');

  $name  = trim($_POST['name'] ?? '');
  $email = trim($_POST['identity'] ?? '');   // keep form name as identity, but it's email now
  $pass  = $_POST['password'] ?? '';

  $_SESSION['old_register'] = ['name'=>$name, 'identity'=>$email];

  if ($name === '' || mb_strlen($name) < 3) { flash('error','Nama minimal 3 karakter.'); back('../views/register.php'); }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { flash('error','Format email tidak valid.'); back('../views/register.php'); }
  if (strlen($pass) < 6) { flash('error','Password minimal 6 karakter.'); back('../views/register.php'); }

  // unique email
  $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
  $stmt->bind_param('s', $email);
  $stmt->execute(); $stmt->store_result();
  if ($stmt->num_rows > 0) { $stmt->close(); flash('error','Email sudah terdaftar.'); back('../views/register.php'); }
  $stmt->close();

  $hash = password_hash($pass, PASSWORD_DEFAULT);

  // created_at is DATETIME, set explicitly with NOW()
  $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, 'user', NOW())");
  $stmt->bind_param('sss', $name, $email, $hash);

  if (!$stmt->execute()) { $msg = 'Gagal mendaftar. '.$stmt->error; $stmt->close(); flash('error',$msg); back('../views/register.php'); }
  $stmt->close();

  unset($_SESSION['old_register']);
  flash('success','Pendaftaran berhasil. Silakan masuk.');
  back('../views/login.php');
}

/**
 * Login dengan email/noHP + password.
 * Expect POST: identity, password
 */
function handle_login(mysqli $conn): void {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') back('../views/login.php');

  $email = trim($_POST['identity'] ?? '');
  $pass  = $_POST['password'] ?? '';

  $_SESSION['old_email'] = $email;

  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $pass === '') {
    flash('error','Email dan Password wajib diisi (email harus valid).');
    back('../views/login.php');
  }

  $stmt = $conn->prepare("SELECT id,name,email,password,role FROM users WHERE email = ? LIMIT 1");
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $user = $stmt->get_result()->fetch_assoc();
  $stmt->close();

  if (!$user || !password_verify($pass, $user['password'])) {
    flash('error','Email atau password salah.');
    back('../views/login.php');
  }

  session_regenerate_id(true);
  $_SESSION['user'] = [
    'id'=>(int)$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role'],
  ];
  unset($_SESSION['old_email']);

  $target = ($user['role']==='admin') ? '../views/admin/dashboard.php' : '../views/dashboard.php';
  if (!file_exists(__DIR__.'/../views/dashboard.php')) $target = '../index.php';
  back($target);
}

/**
 * Logout user aktif.
 */
function handle_logout(): void {
  if (session_status() === PHP_SESSION_ACTIVE) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $params = session_get_cookie_params();
      setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
  }
  flash('success', 'Anda telah keluar.');
  back('../views/login.php');
}
