<?php
$pageTitle = 'Profilim';
require __DIR__ . '/partials/header.php';
ensureAdminsSchema();

$admin = currentAdmin();
if (!$admin) {
    header('Location:/admin/login');
    exit;
}
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'profile';
    if ($action === 'profile') {
        $display = trim($_POST['display_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $username = trim($_POST['username'] ?? '');
        if ($username === '') {
            $error = 'Kullanıcı adı boş olamaz.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Geçerli bir e-posta girin.';
        } else {
            // unique username
            $st = $pdo->prepare('SELECT id FROM admins WHERE LOWER(username)=LOWER(?) AND id<>? LIMIT 1');
            $st->execute([$username, (int)$admin['id']]);
            if ($st->fetch()) {
                $error = 'Bu kullanıcı adı zaten kullanılıyor.';
            } else {
                $avatar = $admin['avatar'] ?? '';
                $up = uploadFile('avatar', 'admins');
                if ($up) {
                    deleteFile($avatar);
                    $avatar = $up;
                }
                if (!empty($_POST['remove_avatar'])) {
                    deleteFile($avatar);
                    $avatar = null;
                }
                $pdo->prepare('UPDATE admins SET username=?, email=?, display_name=?, bio=?, avatar=? WHERE id=?')
                    ->execute([$username, $email ?: null, $display ?: null, $bio ?: null, $avatar, (int)$admin['id']]);
                $_SESSION['admin_username'] = $username;
                $admin = getAdminById((int)$admin['id']);
                logAdminActivity('profile_update','admins',(int)$admin['id'],$username);
                $msg = 'Profil güncellendi.';
            }
        }
    } elseif ($action === 'password') {
        $pass = $_POST['password'] ?? '';
        $pass2 = $_POST['password2'] ?? '';
        if (strlen($pass) < 6) {
            $error = 'Yeni şifre en az 6 karakter olmalı.';
        } elseif ($pass !== $pass2) {
            $error = 'Şifreler eşleşmiyor.';
        } else {
            $pdo->prepare('UPDATE admins SET password=? WHERE id=?')
                ->execute([password_hash($pass, PASSWORD_DEFAULT), (int)$admin['id']]);
            $msg = 'Şifre güncellendi.';
        }
    }
}
?>
<div class="admin-top">
  <div>
    <div class="admin-label">GÜVENLİK</div>
    <h1>Profilim</h1>
  </div>
  <?php if (isSuperAdmin()): ?>
    <a class="btn" href="/admin/admins">Yöneticileri Yönet</a>
  <?php endif; ?>
</div>

<?php if ($msg): ?><div class="alert" style="background:#e7f2e4;color:#4d7747"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<div class="form-panel" style="margin-bottom:24px">
  <h2 style="margin:0 0 16px;font-size:18px">Profil bilgileri</h2>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="profile">
    <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap;margin-bottom:16px">
      <div>
        <?php if (!empty($admin['avatar'])): ?>
          <img src="<?= e(baseUrl($admin['avatar'])) ?>" alt="" style="width:96px;height:96px;border-radius:50%;object-fit:cover;border:2px solid #e8e0d8">
        <?php else: ?>
          <div style="width:96px;height:96px;border-radius:50%;background:#e8e0d8;display:flex;align-items:center;justify-content:center;font-size:32px;color:#8a7a6a">
            <?= e(mb_substr(adminDisplayName($admin), 0, 1)) ?>
          </div>
        <?php endif; ?>
      </div>
      <div style="flex:1;min-width:200px">
        <label>Profil fotoğrafı<input type="file" name="avatar" accept="image/*"></label>
        <?php if (!empty($admin['avatar'])): ?>
          <label style="display:flex;align-items:center;gap:8px;margin-top:8px">
            <input type="checkbox" name="remove_avatar" value="1"> Fotoğrafı kaldır
          </label>
        <?php endif; ?>
        <p style="font-size:12px;color:#888;margin:6px 0 0">Yazar sayfasında görünür. Önerilen: kare, en az 200×200 px.</p>
      </div>
    </div>
    <label>Kullanıcı adı (URL: /yazar/…)<input name="username" value="<?= e($admin['username'] ?? '') ?>" required></label>
    <label>Görünen ad<input name="display_name" value="<?= e($admin['display_name'] ?? '') ?>" placeholder="<?= e($admin['username'] ?? '') ?>"></label>
    <label>E-posta (şifre sıfırlama için)<input type="email" name="email" value="<?= e($admin['email'] ?? '') ?>"></label>
    <label>Biyografi<textarea name="bio" rows="4" placeholder="Yazar sayfasında görünecek kısa tanıtım"><?= e($admin['bio'] ?? '') ?></textarea></label>
    <button class="btn primary" type="submit">Profili Kaydet</button>
  </form>
</div>

<div class="form-panel">
  <h2 style="margin:0 0 16px;font-size:18px">Şifre değiştir</h2>
  <form method="post">
    <input type="hidden" name="action" value="password">
    <label>Yeni şifre<input type="password" name="password" required minlength="6" autocomplete="new-password"></label>
    <label>Yeni şifre tekrar<input type="password" name="password2" required minlength="6" autocomplete="new-password"></label>
    <button class="btn primary" type="submit">Şifreyi Güncelle</button>
  </form>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
