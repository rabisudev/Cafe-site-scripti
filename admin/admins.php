<?php
$pageTitle = 'Yöneticiler';
require __DIR__ . '/partials/header.php';
ensureAdminsSchema();

if (!isSuperAdmin()) {
    header('Location:/admin/account');
    exit;
}

$msg = '';
$error = '';
$editId = (int)($_GET['id'] ?? 0);
$edit = $editId ? getAdminById($editId) : null;

if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($delId === (int)$_SESSION['admin_id']) {
        $error = 'Kendi hesabınızı silemezsiniz.';
    } else {
        $st = $pdo->prepare('SELECT avatar FROM admins WHERE id=?');
        $st->execute([$delId]);
        $av = $st->fetchColumn();
        deleteFile($av ?: null);
        $pdo->prepare('DELETE FROM password_resets WHERE admin_id=?')->execute([$delId]);
        $pdo->prepare('UPDATE blogs SET author_id=NULL WHERE author_id=?')->execute([$delId]);
        logAdminActivity('admin_delete','admins',$delId);
        $pdo->prepare('DELETE FROM admins WHERE id=? AND is_super=0')->execute([$delId]);
        // prevent deleting last super
        $pdo->prepare('DELETE FROM admins WHERE id=? AND is_super=1 AND (SELECT c FROM (SELECT COUNT(*) c FROM admins WHERE is_super=1) t) > 1')->execute([$delId]);
        header('Location:/admin/admins');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $display = trim($_POST['display_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $active = isset($_POST['active']) ? 1 : 0;
    $isSuper = isset($_POST['is_super']) ? 1 : 0;
    $pass = $_POST['password'] ?? '';

    if ($username === '') {
        $error = 'Kullanıcı adı zorunlu.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Geçerli e-posta girin.';
    } else {
        $st = $pdo->prepare('SELECT id FROM admins WHERE LOWER(username)=LOWER(?) AND id<>? LIMIT 1');
        $st->execute([$username, $id]);
        if ($st->fetch()) {
            $error = 'Bu kullanıcı adı zaten var.';
        } else {
            $avatar = null;
            if ($id) {
                $cur = getAdminById($id);
                $avatar = $cur['avatar'] ?? null;
            }
            $up = uploadFile('avatar', 'admins');
            if ($up) {
                if ($avatar) deleteFile($avatar);
                $avatar = $up;
            }
            if (!empty($_POST['remove_avatar']) && $avatar) {
                deleteFile($avatar);
                $avatar = null;
            }
            if ($id) {
                // cannot demote self from super if only one super
                if ($id === (int)$_SESSION['admin_id'] && !$isSuper) {
                    $cnt = (int)$pdo->query('SELECT COUNT(*) FROM admins WHERE is_super=1')->fetchColumn();
                    if ($cnt <= 1) {
                        $isSuper = 1;
                    }
                }
                if ($pass !== '') {
                    if (strlen($pass) < 6) {
                        $error = 'Şifre en az 6 karakter olmalı.';
                    } else {
                        $pdo->prepare('UPDATE admins SET username=?,email=?,display_name=?,bio=?,avatar=?,active=?,is_super=?,password=? WHERE id=?')
                            ->execute([$username, $email ?: null, $display ?: null, $bio ?: null, $avatar, $active, $isSuper, password_hash($pass, PASSWORD_DEFAULT), $id]);
                        logAdminActivity('admin_update','admins',$id,$username);
                    $msg = 'Yönetici güncellendi.';
                    }
                } else {
                    $pdo->prepare('UPDATE admins SET username=?,email=?,display_name=?,bio=?,avatar=?,active=?,is_super=? WHERE id=?')
                        ->execute([$username, $email ?: null, $display ?: null, $bio ?: null, $avatar, $active, $isSuper, $id]);
                    logAdminActivity('admin_update','admins',$id,$username);
                    $msg = 'Yönetici güncellendi.';
                }
                if (!$error) {
                    $edit = getAdminById($id);
                    $editId = $id;
                }
            } else {
                if (strlen($pass) < 6) {
                    $error = 'Yeni hesap için şifre en az 6 karakter olmalı.';
                } else {
                    $pdo->prepare('INSERT INTO admins(username,password,email,display_name,avatar,bio,active,is_super) VALUES(?,?,?,?,?,?,?,?)')
                        ->execute([$username, password_hash($pass, PASSWORD_DEFAULT), $email ?: null, $display ?: null, $avatar, $bio ?: null, $active, $isSuper]);
                    logAdminActivity('admin_create','admins',(int)$pdo->lastInsertId(),$username);
                    $msg = 'Yeni yönetici eklendi.';
                    $edit = null;
                    $editId = 0;
                }
            }
        }
    }
}

$rows = $pdo->query('SELECT id, username, email, display_name, avatar, active, is_super, created_at FROM admins ORDER BY is_super DESC, id ASC')->fetchAll();
?>
<div class="admin-top">
  <div>
    <div class="admin-label">GÜVENLİK</div>
    <h1>Yöneticiler</h1>
  </div>
  <a class="btn primary" href="/admin/admins">+ Yeni Yönetici</a>
</div>

<?php if ($msg): ?><div class="alert" style="background:#e7f2e4;color:#4d7747"><?= e($msg) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<div class="panel" style="margin-bottom:24px">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th></th>
          <th>Kullanıcı</th>
          <th>Görünen ad</th>
          <th>E-posta</th>
          <th>Durum</th>
          <th>İşlem</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td>
              <?php if (!empty($r['avatar'])): ?>
                <img src="<?= e(baseUrl($r['avatar'])) ?>" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover">
              <?php else: ?>
                <span style="display:inline-flex;width:36px;height:36px;border-radius:50%;background:#e8e0d8;align-items:center;justify-content:center;font-size:14px"><?= e(mb_substr($r['display_name'] ?: $r['username'], 0, 1)) ?></span>
              <?php endif; ?>
            </td>
            <td>
              <?= e($r['username']) ?>
              <?php if (!empty($r['is_super'])): ?> <span style="font-size:11px;background:#1B1319;color:#fff;padding:2px 6px;border-radius:4px">Süper</span><?php endif; ?>
            </td>
            <td><?= e($r['display_name'] ?: '—') ?></td>
            <td><?= e($r['email'] ?: '—') ?></td>
            <td><?= !empty($r['active']) ? 'Aktif' : 'Pasif' ?></td>
            <td>
              <a class="table-link" href="/admin/admins?id=<?= (int)$r['id'] ?>">Düzenle</a>
              <?php if ((int)$r['id'] !== (int)$_SESSION['admin_id']): ?>
                <a class="danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Bu yönetici silinsin mi?')">Sil</a>
              <?php endif; ?>
              <a class="table-link" href="<?= e(authorUrl($r['username'], 'tr')) ?>" target="_blank">Yazar sayfası</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="form-panel">
  <h2 style="margin:0 0 16px;font-size:18px"><?= $edit ? 'Yöneticiyi Düzenle' : 'Yeni Yönetici' ?></h2>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <label>Kullanıcı adı<input name="username" value="<?= e($edit['username'] ?? '') ?>" required></label>
    <label>Görünen ad<input name="display_name" value="<?= e($edit['display_name'] ?? '') ?>"></label>
    <label>E-posta<input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>"></label>
    <label>Biyografi<textarea name="bio" rows="3"><?= e($edit['bio'] ?? '') ?></textarea></label>
    <label>Profil fotoğrafı<input type="file" name="avatar" accept="image/*"></label>
    <?php if (!empty($edit['avatar'])): ?>
      <p><img src="<?= e(baseUrl($edit['avatar'])) ?>" alt="" style="width:64px;height:64px;border-radius:50%;object-fit:cover">
      <label style="display:inline-flex;align-items:center;gap:6px;margin-left:12px"><input type="checkbox" name="remove_avatar" value="1"> Kaldır</label></p>
    <?php endif; ?>
    <label>Şifre<?= $edit ? ' (değiştirmek için doldurun)' : '' ?><input type="password" name="password" <?= $edit ? '' : 'required minlength="6"' ?> autocomplete="new-password"></label>
    <label style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="active" value="1" <?= !$edit || !empty($edit['active']) ? 'checked' : '' ?>> Aktif</label>
    <label style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="is_super" value="1" <?= !empty($edit['is_super']) ? 'checked' : '' ?>> Süper yönetici (diğer adminleri yönetebilir)</label>
    <button class="btn primary" type="submit"><?= $edit ? 'Güncelle' : 'Ekle' ?></button>
    <?php if ($edit): ?><a class="btn" href="/admin/admins">İptal</a><?php endif; ?>
  </form>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
