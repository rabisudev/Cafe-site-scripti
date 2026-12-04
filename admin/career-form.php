<?php
$pageTitle = 'Pozisyon Düzenle';
require __DIR__ . '/partials/header.php';

try { $pdo->query('SELECT 1 FROM career_positions LIMIT 1'); }
catch (Throwable $e) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS career_positions (
          id int(11) NOT NULL AUTO_INCREMENT, title varchar(180) NOT NULL, description text,
          requirements text, apply_url varchar(500) DEFAULT NULL, active tinyint(1) NOT NULL DEFAULT 1,
          sort_order int(11) DEFAULT 0, created_at timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Throwable $x) {}
}

$id = (int)($_GET['id'] ?? 0);
$item = null;
if ($id) {
    $st = $pdo->prepare('SELECT * FROM career_positions WHERE id=?');
    $st->execute([$id]);
    $item = $st->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $req = trim($_POST['requirements'] ?? '');
    $apply = trim($_POST['apply_url'] ?? '');
    $sort = (int)($_POST['sort_order'] ?? 0);
    $active = isset($_POST['active']) ? 1 : 0;

    if ($id) {
        $pdo->prepare('UPDATE career_positions SET title=?, description=?, requirements=?, apply_url=?, active=?, sort_order=? WHERE id=?')
            ->execute([$title, $desc, $req, $apply ?: null, $active, $sort, $id]);
    } else {
        $pdo->prepare('INSERT INTO career_positions(title, description, requirements, apply_url, active, sort_order) VALUES(?,?,?,?,?,?)')
            ->execute([$title, $desc, $req, $apply ?: null, $active, $sort]);
    }
    if (!$id) $id=(int)$pdo->lastInsertId();
    saveContentTranslations('career_positions',$id,['title'=>$_POST['en_title']??'', 'description'=>$_POST['en_description']??'', 'requirements'=>$_POST['en_requirements']??'']);
    header('Location: /admin/careers');
    exit;
}
?>
<div class="admin-top">
  <div>
    <div class="admin-label">İÇERİK</div>
    <h1><?= $item ? 'Pozisyonu Düzenle' : 'Yeni Pozisyon' ?></h1>
  </div>
</div>

<div class="form-panel">
  <form method="post">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="form-grid">
      <label>Pozisyon adı
        <input name="title" required value="<?= e($item['title'] ?? '') ?>">
      </label>
      <?= translationInput('title','Pozisyon adı',$item ? contentText('career_positions',(int)$item['id'],'title','') : '') ?>
      <label>Sıra
        <input name="sort_order" type="number" value="<?= (int)($item['sort_order'] ?? 0) ?>">
      </label>
      <label class="checkbox-label">
        <input type="checkbox" name="active" value="1" <?= !isset($item) || !empty($item['active']) ? 'checked' : '' ?>> Aktif
      </label>
      <label>Başvuru linki (opsiyonel)
        <input name="apply_url" value="<?= e($item['apply_url'] ?? '') ?>" placeholder="/contact veya https://...">
      </label>
    </div>
    <label>Açıklama
      <textarea name="description" rows="4"><?= e($item['description'] ?? '') ?></textarea>
    </label>
    <?= translationInput('description','Açıklama',$item ? contentText('career_positions',(int)$item['id'],'description','') : '',true,4) ?>
    <label>Gereksinimler
      <textarea name="requirements" rows="3"><?= e($item['requirements'] ?? '') ?></textarea>
    </label>
    <?= translationInput('requirements','Gereksinimler',$item ? contentText('career_positions',(int)$item['id'],'requirements','') : '',true,3) ?>
    <div class="form-actions" style="margin-top:20px">
      <button type="submit" class="btn primary">Kaydet</button>
      <a href="/admin/careers" class="btn">İptal</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
