<?php
// Simple Order Payment page (no database)
// Save this file as order_payment_simple.php and place it in your XAMPP htdocs folder.
// It uses PHP session to keep payments during the browser session for quick testing.

session_start();

if (!isset($_SESSION['payments'])) {
    $_SESSION['payments'] = [];
}

// handle form submit
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rental_id = isset($_POST['rental_id']) ? intval($_POST['rental_id']) : 0;
    $amount = isset($_POST['amount']) ? trim($_POST['amount']) : '';
    $payment_date = isset($_POST['payment_date']) ? $_POST['payment_date'] : date('Y-m-d H:i:s');
    $status = isset($_POST['status']) ? $_POST['status'] : 'pending';

    if ($rental_id <= 0) $errors[] = 'Rental ID harus diisi.';
    if ($amount === '' || !is_numeric($amount) || floatval($amount) <= 0) $errors[] = 'Jumlah tidak valid.';

    if (empty($errors)) {
        $pay = [
            'id' => count($_SESSION['payments']) + 1,
            'rental_id' => $rental_id,
            'amount' => number_format((float)$amount, 2, '.', ''),
            'payment_date' => $payment_date,
            'status' => $status,
        ];
        $_SESSION['payments'][] = $pay;
        $success = 'Pembayaran tersimpan (sesi).';
    }
}

// helper escape
function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Payment - CinePam (Simple)</title>
<style>
  :root{
    --bg:#0b0b0b;
    --panel:#111213;
    --muted:#9aa0a6;
    --accent:#c62828; /* red */
    --card:#171718;
    --glass: rgba(255,255,255,0.03);
  }
  html,body{height:100%;margin:0;font-family:Inter,Segoe UI,Helvetica,Arial;background:linear-gradient(180deg,#040404 0%, #0b0b0b 100%);color:#eee}
  .container{max-width:980px;margin:30px auto;padding:20px;display:grid;grid-template-columns:1fr 380px;gap:24px}
  .left{}
  .card{background:var(--card);padding:22px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.6);border:1px solid rgba(255,255,255,0.03)}
  h1{margin:0 0 12px;font-size:22px}
  label{display:block;font-size:13px;color:var(--muted);margin-top:10px}
  input[type="number"], input[type="text"], input[type="datetime-local"], select{width:100%;padding:10px;border-radius:6px;border:1px solid rgba(255,255,255,0.06);background:transparent;color:#fff;margin-top:6px;box-sizing:border-box}
  .btn{display:inline-block;padding:10px 14px;border-radius:8px;background:var(--accent);color:#fff;border:0;margin-top:12px;cursor:pointer}
  .muted{color:var(--muted);font-size:13px}
  table{width:100%;border-collapse:collapse;margin-top:14px}
  th,td{padding:10px;border-bottom:1px solid rgba(255,255,255,0.03);text-align:left;font-size:14px}
  th{color:var(--muted);font-weight:600;font-size:13px}
  .status{padding:6px 8px;border-radius:6px;font-weight:600;font-size:13px}
  .s-pending{background:rgba(255,193,7,0.12);color:#ffc107}
  .s-paid{background:rgba(76,175,80,0.12);color:#4caf50}
  .s-failed{background:rgba(244,67,54,0.12);color:#f44336}
  .right h2{margin-top:0}
  .note{background:var(--glass);padding:10px;border-radius:6px;color:var(--muted);font-size:13px}
  .errors{background:#2b0a0a;padding:10px;border-radius:6px;color:#ffb3b3;margin-bottom:10px}
  .success{background:#052b14;padding:10px;border-radius:6px;color:#b3ffcf;margin-bottom:10px}
  @media(max-width:900px){.container{grid-template-columns:1fr;padding:12px}}
</style>
</head>
<body>
<div class="container">
  <div class="left">
    <div class="card">
      <h1>CinePam — Payment</h1>
      <p class="muted">Form pembayaran sederhana. Tema gelap seperti gambar referensi, atribut minimal sesuai kebutuhan.</p>

      <?php if(!empty($errors)): ?>
        <div class="errors">
          <ul style="margin:0 0 0 18px;padding:0;">
            <?php foreach($errors as $err): ?><li><?php echo e($err); ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if($success): ?>
        <div class="success"><?php echo e($success); ?></div>
      <?php endif; ?>

      <form method="post" class="form-card">
        <label>Rental ID</label>
        <input type="number" name="rental_id" required placeholder="Masukkan ID penyewaan" value="<?php echo e($_POST['rental_id'] ?? ''); ?>">

        <label>Amount (IDR)</label>
        <input type="text" name="amount" required placeholder="50000.00" value="<?php echo e($_POST['amount'] ?? ''); ?>">

        <label>Payment Date</label>
        <input type="datetime-local" name="payment_date" value="<?php echo e($_POST['payment_date'] ?? date('Y-m-d\\TH:i')); ?>">

        <label>Status</label>
        <select name="status">
          <option value="pending" <?php if(($_POST['status'] ?? '')==='pending') echo 'selected'; ?>>pending</option>
          <option value="paid" <?php if(($_POST['status'] ?? '')==='paid') echo 'selected'; ?>>paid</option>
          <option value="failed" <?php if(($_POST['status'] ?? '')==='failed') echo 'selected'; ?>>failed</option>
        </select>

        <button class="btn" type="submit">Simpan Pembayaran</button>
      </form>

      <div style="margin-top:18px">
        <h3 style="margin:0 0 8px 0">Daftar Pembayaran (sesi)</h3>
        <?php if(empty($_SESSION['payments'])): ?>
          <div class="note">Belum ada pembayaran yang tercatat.</div>
        <?php else: ?>
          <table>
            <thead><tr><th>ID</th><th>Rental</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach(array_reverse($_SESSION['payments']) as $p): ?>
                <tr>
                  <td><?php echo e($p['id']); ?></td>
                  <td><?php echo e($p['rental_id']); ?></td>
                  <td>Rp <?php echo number_format($p['amount'], 2, ',', '.'); ?></td>
                  <td><?php echo e($p['payment_date']); ?></td>
                  <td><span class="status s-<?php echo e($p['status']); ?>"><?php echo e($p['status']); ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="right">
    <div class="card">
      <h2>CinePam</h2>
      <p class="muted">Preview tema & atribut sederhana.</p>
      <div class="note">
        Atribut tabel pembayaran:<br>
        <strong>id</strong> INT — Primary Key (session index)<br>
        <strong>rental_id</strong> INT — ID penyewaan<br>
        <strong>amount</strong> DECIMAL(10,2) — Nominal<br>
        <strong>payment_date</strong> DATETIME — Waktu pembayaran<br>
        <strong>status</strong> ENUM('pending','paid','failed') — Status pembayaran
      </div>
    </div>
  </div>
</div>
</body>
</html>