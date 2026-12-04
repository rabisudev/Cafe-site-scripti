<?php
$pageTitle = 'Header & Footer Menüsü';
require __DIR__ . '/partials/header.php';
ensureNavigationTable();

$edit = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM navigation_items WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}
if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM navigation_items WHERE id=?')->execute([(int)$_GET['delete']]);
    header('Location: /admin/menu');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $area = $_POST['area'] === 'footer' ? 'footer' : 'header';
    $group = trim($_POST['group_name'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $icon = trim($_POST['icon'] ?? '');
    if ($icon !== '' && strpos($icon, 'fa-') === 0 && strpos($icon, ' ') === false) {
        $icon = 'fa-solid ' . $icon;
    }
    $target = isset($_POST['target_blank']) ? 1 : 0;
    $active = isset($_POST['active']) ? 1 : 0;
    $sort = (int)($_POST['sort_order'] ?? 0);
    if ($title !== '' && $url !== '') {
        if ($id) {
            $pdo->prepare('UPDATE navigation_items SET area=?,group_name=?,title=?,url=?,icon=?,target_blank=?,active=?,sort_order=? WHERE id=?')
                ->execute([$area, $group, $title, $url, $icon, $target, $active, $sort, $id]);
        } else {
            $pdo->prepare('INSERT INTO navigation_items(area,group_name,title,url,icon,target_blank,active,sort_order) VALUES(?,?,?,?,?,?,?,?)')
                ->execute([$area, $group, $title, $url, $icon, $target, $active, $sort]);
            $id = (int)$pdo->lastInsertId();
        }
        saveContentTranslations('navigation_items', $id, [
            'title' => $_POST['en_title'] ?? '',
            'group_name' => $_POST['en_group_name'] ?? '',
        ]);
    }
    header('Location: /admin/menu');
    exit;
}

$rows = $pdo->query('SELECT * FROM navigation_items ORDER BY area, group_name, sort_order, id')->fetchAll();

$iconChoices = [
    'fa-solid fa-house' => 'Ana sayfa',
    'fa-solid fa-mug-hot' => 'Kahve',
    'fa-solid fa-utensils' => 'Menü / yemek',
    'fa-solid fa-cookie-bite' => 'Tatlı',
    'fa-solid fa-cake-candles' => 'Pasta',
    'fa-solid fa-ice-cream' => 'Dondurma',
    'fa-solid fa-bread-slice' => 'Ekmek',
    'fa-solid fa-martini-glass' => 'İçecek',
    'fa-solid fa-info' => 'Bilgi',
    'fa-solid fa-circle-info' => 'Hakkımızda',
    'fa-solid fa-newspaper' => 'Blog',
    'fa-solid fa-images' => 'Galeri',
    'fa-solid fa-image' => 'Görsel',
    'fa-solid fa-briefcase' => 'Kariyer',
    'fa-solid fa-envelope' => 'İletişim',
    'fa-solid fa-phone' => 'Telefon',
    'fa-solid fa-location-dot' => 'Konum',
    'fa-solid fa-store' => 'Mağaza',
    'fa-solid fa-motorcycle' => 'Teslimat',
    'fa-solid fa-truck' => 'Kargo',
    'fa-solid fa-cart-shopping' => 'Alışveriş',
    'fa-solid fa-bag-shopping' => 'Çanta',
    'fa-solid fa-heart' => 'Favori',
    'fa-solid fa-star' => 'Yıldız',
    'fa-solid fa-gift' => 'Hediye',
    'fa-solid fa-clock' => 'Saat',
    'fa-solid fa-calendar' => 'Takvim',
    'fa-solid fa-user' => 'Kullanıcı',
    'fa-solid fa-users' => 'Ekip',
    'fa-solid fa-file-lines' => 'Sayfa',
    'fa-solid fa-book' => 'Kitap',
    'fa-solid fa-tag' => 'Etiket',
    'fa-solid fa-tags' => 'Etiketler',
    'fa-solid fa-leaf' => 'Doğal',
    'fa-solid fa-seedling' => 'Organik',
    'fa-solid fa-fire' => 'Sıcak',
    'fa-solid fa-snowflake' => 'Soğuk',
    'fa-solid fa-globe' => 'Web',
    'fa-solid fa-link' => 'Link',
    'fa-solid fa-arrow-right' => 'Ok',
    'fa-solid fa-chevron-right' => 'Chevron',
    'fa-brands fa-instagram' => 'Instagram',
    'fa-brands fa-facebook-f' => 'Facebook',
    'fa-brands fa-x-twitter' => 'X / Twitter',
    'fa-brands fa-youtube' => 'YouTube',
    'fa-brands fa-whatsapp' => 'WhatsApp',
];

$currentIcon = trim((string)($edit['icon'] ?? ''));
?>
<div class="admin-top">
  <div>
    <div class="admin-label">TASARIM</div>
    <h1>Header & Footer Menüsü</h1>
    <p class="muted">Üst ve alt menü öğelerini yönet. İkonu listeden seç — yazmana gerek yok.</p>
  </div>
</div>

<div class="split">
  <div class="form-panel">
    <h2><?= $edit ? 'Menüyü Düzenle' : 'Yeni Menü Öğesi' ?></h2>
    <form method="post">
      <input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">

      <label>Alan
        <select name="area">
          <option value="header" <?= ($edit['area'] ?? 'header') === 'header' ? 'selected' : '' ?>>Header</option>
          <option value="footer" <?= ($edit['area'] ?? '') === 'footer' ? 'selected' : '' ?>>Footer</option>
        </select>
      </label>

      <label>Footer grup adı
        <input name="group_name" value="<?= e($edit['group_name'] ?? '') ?>" placeholder="Örn. Hakkımızda">
      </label>
      <label>Footer grup adı (English)
        <input name="en_group_name" value="<?= e($edit ? contentText('navigation_items', (int)$edit['id'], 'group_name', '') : '') ?>">
      </label>

      <label>Başlık
        <input required name="title" value="<?= e($edit['title'] ?? '') ?>">
      </label>
      <?= translationInput('title', 'Başlık', $edit ? contentText('navigation_items', (int)$edit['id'], 'title', '') : '') ?>

      <label>URL
        <input required name="url" value="<?= e($edit['url'] ?? '') ?>" placeholder="/menu veya https://...">
      </label>

      <label>İkon
        <input type="hidden" name="icon" id="iconValue" value="<?= e($currentIcon) ?>">
        <div class="icon-picker-current" id="iconPreview">
          <?php if ($currentIcon !== ''): ?>
            <i class="<?= e($currentIcon) ?>"></i>
            <code><?= e($currentIcon) ?></code>
          <?php else: ?>
            <span class="muted">İkon seçilmedi</span>
          <?php endif; ?>
          <button type="button" class="btn" id="iconClear" style="margin-left:auto">Temizle</button>
        </div>
        <div class="icon-picker-grid" id="iconGrid" role="listbox" aria-label="İkon seç">
          <?php foreach ($iconChoices as $cls => $label): ?>
            <button type="button"
                    class="icon-pick <?= $currentIcon === $cls ? 'is-selected' : '' ?>"
                    data-icon="<?= e($cls) ?>"
                    title="<?= e($label) ?>"
                    aria-label="<?= e($label) ?>">
              <i class="<?= e($cls) ?>"></i>
            </button>
          <?php endforeach; ?>
        </div>
        <small class="form-help">Tıkla ve seç. Header / footer menüde başlığın yanında görünür.</small>
      </label>

      <label>Sıra
        <input type="number" name="sort_order" value="<?= e($edit['sort_order'] ?? 0) ?>">
      </label>
      <label class="check"><input type="checkbox" name="target_blank" <?= !empty($edit['target_blank']) ? 'checked' : '' ?>> Yeni sekmede aç</label>
      <label class="check"><input type="checkbox" name="active" <?= !isset($edit['active']) || $edit['active'] ? 'checked' : '' ?>> Aktif</label>

      <button class="btn primary" type="submit">Kaydet</button>
      <?php if ($edit): ?><a class="btn" href="/admin/menu">İptal</a><?php endif; ?>
    </form>
  </div>

  <div class="panel">
    <h2>Mevcut Menü Öğeleri</h2>
    <?php if (!$rows): ?>
      <p class="muted">Henüz özel menü yok. Varsayılan menü gösterilir.</p>
    <?php endif; ?>
    <?php foreach ($rows as $r): ?>
      <div class="category-list">
        <div>
          <span style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
            <?php if (!empty($r['icon'])): ?><i class="<?= e($r['icon']) ?>" style="width:18px;text-align:center;opacity:.85"></i><?php endif; ?>
            <strong><?= e(strtoupper($r['area'])) ?></strong>
            · <?= e(contentText('navigation_items', (int)$r['id'], 'title', $r['title'])) ?>
            <small><?= e($r['url']) ?></small>
          </span>
          <span>
            <a href="?edit=<?= (int)$r['id'] ?>">Düzenle</a>
            <a class="danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Bu menü silinsin mi?')">Sil</a>
          </span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<style>
  .icon-picker-current {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border: 1px solid #e5e0d8;
    border-radius: 10px;
    background: #faf8f5;
    margin-bottom: 10px;
    min-height: 44px;
  }
  .icon-picker-current i { font-size: 18px; }
  .icon-picker-current code { font-size: 12px; color: #666; }
  .icon-picker-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(42px, 1fr));
    gap: 6px;
    max-height: 220px;
    overflow-y: auto;
    padding: 8px;
    border: 1px solid #e5e0d8;
    border-radius: 10px;
    background: #fff;
  }
  .icon-pick {
    width: 42px;
    height: 42px;
    border: 1px solid transparent;
    border-radius: 8px;
    background: #f7f4ef;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #1b1319;
    transition: border-color .15s, background .15s, transform .1s;
  }
  .icon-pick:hover { border-color: #c4b8a8; background: #fff; }
  .icon-pick.is-selected {
    border-color: #006241;
    background: #e8f5ef;
    color: #006241;
    box-shadow: 0 0 0 2px rgba(0,98,65,.15);
  }
  .icon-pick i { font-size: 16px; pointer-events: none; }
</style>
<script>
(function () {
  var input = document.getElementById('iconValue');
  var preview = document.getElementById('iconPreview');
  var grid = document.getElementById('iconGrid');
  var clearBtn = document.getElementById('iconClear');
  if (!input || !grid) return;

  function setIcon(cls) {
    input.value = cls || '';
    grid.querySelectorAll('.icon-pick').forEach(function (b) {
      b.classList.toggle('is-selected', b.getAttribute('data-icon') === cls);
    });
    if (cls) {
      preview.innerHTML = '<i class="' + cls + '"></i><code>' + cls + '</code>';
      preview.appendChild(clearBtn);
    } else {
      preview.innerHTML = '<span class="muted">İkon seçilmedi</span>';
      preview.appendChild(clearBtn);
    }
  }

  grid.addEventListener('click', function (e) {
    var btn = e.target.closest('.icon-pick');
    if (!btn) return;
    setIcon(btn.getAttribute('data-icon'));
  });
  clearBtn.addEventListener('click', function () { setIcon(''); });
})();
</script>
<?php require __DIR__ . '/partials/footer.php'; ?>
