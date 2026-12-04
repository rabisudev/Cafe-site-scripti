<?php
require_once __DIR__.'/../config.php';
ensureAdminsSchema();
if (!empty($_SESSION['admin_id'])) {
    header('Location:/admin/');
    exit;
}
$token = trim((string)($_GET['token'] ?? $_POST['token'] ?? ''));
$admin = $token !== '' ? validatePasswordResetToken($token) : null;
$error = '';
$msg = '';
if (!$admin) {
    $error = 'Geçersiz veya süresi dolmuş bağlantı. Lütfen tekrar şifre sıfırlama isteyin.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';
    if (strlen($pass) < 6) {
        $error = 'Yeni şifre en az 6 karakter olmalı.';
    } elseif ($pass !== $pass2) {
        $error = 'Şifreler eşleşmiyor.';
    } else {
        $pdo->prepare('UPDATE admins SET password=? WHERE id=?')
            ->execute([password_hash($pass, PASSWORD_DEFAULT), (int)$admin['id']]);
        markPasswordResetUsed((int)$admin['reset_id']);
        $msg = 'Şifreniz güncellendi. Artık giriş yapabilirsiniz.';
        $admin = null; // hide form
    }
}
?><!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Yeni Şifre | Mila Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/admin/admin.css">
</head>
<body>
<div class="login-page">
  <form class="login-card" method="post">
    <div class="login-logo">Mila</div>
    <h1>Yeni Şifre Belirle</h1>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if ($msg): ?>
      <div class="alert" style="background:#e7f2e4;color:#4d7747"><?= e($msg) ?></div>
      <p style="margin-top:16px;text-align:center;font-size:14px">
        <a href="/admin/login" class="btn primary" style="display:inline-block;text-decoration:none">Giriş Yap</a>
      </p>
    <?php elseif ($admin): ?>
      <p>Hesap: <strong><?= e(adminDisplayName($admin)) ?></strong> (<?= e($admin['username']) ?>)</p>
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <label>Yeni şifre<input type="password" name="password" required minlength="6" autocomplete="new-password"></label>
      <label>Yeni şifre tekrar<input type="password" name="password2" required minlength="6" autocomplete="new-password"></label>
      <button class="btn primary" type="submit">Şifreyi Kaydet</button>
    <?php else: ?>
      <p style="margin-top:16px;text-align:center;font-size:14px">
        <a href="/admin/forgot-password" style="color:#6b5b4f;text-decoration:underline">Yeni bağlantı iste</a>
      </p>
    <?php endif; ?>
    <p style="margin-top:16px;text-align:center;font-size:14px">
      <a href="/admin/login" style="color:#6b5b4f;text-decoration:underline">Giriş sayfasına dön</a>
    </p>
  </form>
</div>
</body>
</html>
