<?php
require_once __DIR__.'/../config.php';
ensureAdminsSchema();
if (!empty($_SESSION['admin_id'])) {
    header('Location:/admin/');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT * FROM admins WHERE username=? AND active=1 LIMIT 1');
    $st->execute([$u]);
    $a = $st->fetch();
    if ($a && password_verify($p, $a['password'])) {
        $_SESSION['admin_id'] = $a['id'];
        $_SESSION['admin_username'] = $a['username'];
        logAdminActivity('login', 'admins', (int)$a['id'], $a['username']);
        header('Location:/admin/');
        exit;
    }
    $error = 'Kullanıcı adı veya şifre hatalı.';
}
?><!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mila Admin Giriş</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/admin/admin.css">
</head>
<body>
<div class="login-page">
  <form class="login-card" method="post">
    <div class="login-logo">Mila</div>
    <h1>Yönetim Paneli</h1>
    <p>Site içeriklerini buradan yönetebilirsiniz.</p>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <label>Kullanıcı adı<input name="username" required autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>"></label>
    <label>Şifre<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn primary" type="submit">Giriş Yap</button>
    <p style="margin-top:16px;text-align:center;font-size:14px">
      <a href="/admin/forgot-password" style="color:#6b5b4f;text-decoration:underline">Şifremi unuttum</a>
    </p>
  </form>
</div>
</body>
</html>
