<?php
require_once __DIR__.'/../config.php';
ensureAdminsSchema();
if (!empty($_SESSION['admin_id'])) {
    header('Location:/admin/');
    exit;
}
$msg = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['identity'] ?? '');
    if ($input === '') {
        $error = 'Kullanıcı adı veya e-posta girin.';
    } else {
        $st = $pdo->prepare('SELECT * FROM admins WHERE (username=? OR email=?) AND active=1 LIMIT 1');
        $st->execute([$input, $input]);
        $admin = $st->fetch();
        // Always show same message (no user enumeration)
        $msg = 'Eğer bu bilgilerle kayıtlı bir hesap varsa, şifre sıfırlama bağlantısı e-posta adresinize gönderildi. Bağlantı 1 saat geçerlidir.';
        if ($admin) {
            $token = createPasswordResetToken((int)$admin['id']);
            $email = trim((string)($admin['email'] ?? ''));
            if ($token && $email !== '') {
                $resetUrl = siteOrigin() . '/admin/reset-password?token=' . urlencode($token);
                $subject = 'Mila Admin – Şifre Sıfırlama';
                $body = "Merhaba " . adminDisplayName($admin) . ",\n\n"
                    . "Şifre sıfırlama talebiniz alındı. Aşağıdaki bağlantıya tıklayarak yeni şifrenizi belirleyebilirsiniz:\n\n"
                    . $resetUrl . "\n\n"
                    . "Bu bağlantı 1 saat geçerlidir. Talebi siz yapmadıysanız bu e-postayı yok sayın.\n\n"
                    . "Mila Yönetim Paneli";
                $headers = "From: noreply@" . ($_SERVER['HTTP_HOST'] ?? 'milacafe.com.tr') . "\r\n"
                    . "Content-Type: text/plain; charset=UTF-8\r\n";
                @mail($email, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
            } elseif ($token && $email === '') {
                // No email on account: still create token; show generic message
                // (Super admin can reset from panel)
            }
        }
    }
}
?><!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Şifremi Unuttum | Mila Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/admin/admin.css">
</head>
<body>
<div class="login-page">
  <form class="login-card" method="post">
    <div class="login-logo">Mila</div>
    <h1>Şifremi Unuttum</h1>
    <p>Kullanıcı adınızı veya hesap e-postanızı girin. Sıfırlama bağlantısı e-posta ile gönderilir.</p>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if ($msg): ?><div class="alert" style="background:#e7f2e4;color:#4d7747"><?= e($msg) ?></div><?php endif; ?>
    <?php if (!$msg): ?>
      <label>Kullanıcı adı veya e-posta<input name="identity" required autocomplete="username" value="<?= e($_POST['identity'] ?? '') ?>"></label>
      <button class="btn primary" type="submit">Sıfırlama Bağlantısı Gönder</button>
    <?php endif; ?>
    <p style="margin-top:16px;text-align:center;font-size:14px">
      <a href="/admin/login" style="color:#6b5b4f;text-decoration:underline">Giriş sayfasına dön</a>
    </p>
  </form>
</div>
</body>
</html>
