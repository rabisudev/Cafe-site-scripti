<?php
$pageTitle = 'Ürün Düzenle';
require __DIR__ . '/partials/header.php';

$id = (int)($_GET['id'] ?? 0);
$item = null;
$attrs = [];

if ($id) {
    $st = $pdo->prepare('SELECT * FROM products WHERE id=?');
    $st->execute([$id]);
    $item = $st->fetch();
    if ($item) {
        $ast = $pdo->prepare('SELECT * FROM product_attributes WHERE product_id=? ORDER BY sort_order, id');
        $ast->execute([$id]);
        $attrs = $ast->fetchAll();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)str_replace(',', '.', $_POST['price'] ?? 0);
    $cat = (int)($_POST['category_id'] ?? 0);
    $badge = trim($_POST['badge'] ?? '');
    $order_link = trim($_POST['order_link'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    if ($slug === '') $slug = slugify($name);
    $slug = slugify($slug);
    $baseSlug = $slug;
    $n = 2;
    while (true) {
        $q = $pdo->prepare('SELECT id FROM products WHERE slug=? AND id<>? LIMIT 1');
        $q->execute([$slug, $id]);
        if (!$q->fetchColumn()) break;
        $slug = $baseSlug . '-' . $n++;
    }
    $sort = (int)($_POST['sort_order'] ?? 0);
    $active = isset($_POST['active']) ? 1 : 0;
    $image = $item['image'] ?? '';
    $up = uploadFile('image', 'products');
    if ($up) {
        deleteFile($image);
        $image = $up;
    }

    // Ensure columns exist (graceful)
    try {
        $pdo->query("SELECT order_link FROM products LIMIT 1");
    } catch (Throwable $e) {
        try { $pdo->exec("ALTER TABLE products ADD COLUMN order_link VARCHAR(500) DEFAULT NULL AFTER badge"); } catch(Throwable $x){}
    }
    try {
        $pdo->query("SELECT 1 FROM product_attributes LIMIT 1");
    } catch (Throwable $e) {
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS product_attributes (
              id int(11) NOT NULL AUTO_INCREMENT, product_id int(11) NOT NULL,
              attr_key varchar(120) NOT NULL, attr_value text NOT NULL, sort_order int(11) DEFAULT 0,
              PRIMARY KEY (id), KEY product_id (product_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch(Throwable $x){}
    }

    if ($id) {
        $pdo->prepare('UPDATE products SET category_id=?, name=?, slug=?, description=?, price=?, badge=?, order_link=?, image=?, active=?, sort_order=? WHERE id=?')
            ->execute([$cat ?: null, $name, $slug, $desc, $price, $badge, $order_link ?: null, $image, $active, $sort, $id]);
    } else {
        $pdo->prepare('INSERT INTO products(category_id, name, slug, description, price, badge, order_link, image, active, sort_order) VALUES(?,?,?,?,?,?,?,?,?,?)')
            ->execute([$cat ?: null, $name, $slug, $desc, $price, $badge, $order_link ?: null, $image, $active, $sort]);
        $id = (int)$pdo->lastInsertId();
    }

    saveContentTranslations('products', $id, ['name'=>$_POST['en_name']??'', 'description'=>$_POST['en_description']??'', 'badge'=>$_POST['en_badge']??'']);

    // Attributes: delete old, insert new
    $pdo->prepare('DELETE FROM product_attributes WHERE product_id=?')->execute([$id]);
    $keys = $_POST['attr_key'] ?? [];
    $vals = $_POST['attr_value'] ?? [];
    $enKeys = $_POST['en_attr_key'] ?? [];
    $enVals = $_POST['en_attr_value'] ?? [];
    if (is_array($keys) && is_array($vals)) {
        $ins = $pdo->prepare('INSERT INTO product_attributes(product_id, attr_key, attr_value, sort_order) VALUES(?,?,?,?)');
        $order = 0;
        foreach ($keys as $i => $k) {
            $k = trim((string)$k);
            $v = trim((string)($vals[$i] ?? ''));
            if ($k === '' && $v === '') continue;
            $ins->execute([$id, $k ?: 'Özellik', $v, $order++]);
            $attrId=(int)$pdo->lastInsertId();
            saveContentTranslations('product_attributes',$attrId,['attr_key'=>$enKeys[$i]??'', 'attr_value'=>$enVals[$i]??'']);
        }
    }


    // Product-specific order links (independent from /delivery partners)
    if (function_exists('ensureProductOrderLinksTable')) ensureProductOrderLinksTable();
    $pdo->prepare('DELETE FROM product_order_links WHERE product_id=?')->execute([$id]);
    $olNames = $_POST['ol_name'] ?? [];
    $olUrls  = $_POST['ol_url'] ?? [];
    $olColors = $_POST['ol_color'] ?? [];
    $olOldLogos = $_POST['ol_old_logo'] ?? [];
    if (is_array($olNames)) {
        $insOl = $pdo->prepare('INSERT INTO product_order_links(product_id,name,logo,url,color,sort_order,active) VALUES(?,?,?,?,?,?,1)');
        foreach ($olNames as $i => $n) {
            $n = trim((string)$n);
            $u = trim((string)($olUrls[$i] ?? ''));
            if ($n === '' || $u === '') continue;
            $color = trim((string)($olColors[$i] ?? '#006241')) ?: '#006241';
            $logo = trim((string)($olOldLogos[$i] ?? ''));
            // optional new upload per row: ol_logo_$i
            $fileKey = 'ol_logo_' . $i;
            if (!empty($_FILES[$fileKey]['name'])) {
                // temporarily map to uploadFile style if helper exists
                if (function_exists('uploadFile')) {
                    // uploadFile expects field name - use custom move
                }
                $ext = strtolower(pathinfo($_FILES[$fileKey]['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','webp','gif','svg'], true) && is_uploaded_file($_FILES[$fileKey]['tmp_name'])) {
                    $dir = __DIR__ . '/../uploads/delivery';
                    if (!is_dir($dir)) @mkdir($dir, 0755, true);
                    $fname = uniqid('ol_', true) . '.' . $ext;
                    if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $dir . '/' . $fname)) {
                        $logo = 'uploads/delivery/' . $fname;
                    }
                }
            }
            $insOl->execute([$id, $n, $logo ?: null, $u, $color, (int)$i]);
        }
    }


    header('Location: /admin/products');
    exit;
}

$orderLinks = [];
if ($id && function_exists('ensureProductOrderLinksTable')) {
    try {
        ensureProductOrderLinksTable();
        $stOl = $pdo->prepare('SELECT * FROM product_order_links WHERE product_id=? ORDER BY sort_order, id');
        $stOl->execute([$id]);
        $orderLinks = $stOl->fetchAll();
    } catch (Throwable $e) {}
}

$cats = $pdo->query('SELECT * FROM categories ORDER BY sort_order, id')->fetchAll();
$catsByParent = [];
foreach ($cats as $c) {
    $pid = (int)($c['parent_id'] ?? 0);
    $catsByParent[$pid][] = $c;
}
$parentCats = $catsByParent[0] ?? [];
?>
<div class="admin-top">
  <div>
    <div class="admin-label">MENÜ</div>
    <h1><?= $item ? 'Ürünü Düzenle' : 'Ürün Ekle' ?></h1>
  </div>
</div>

<div class="form-panel">
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="form-grid">
      <label>Ürün adı
        <input name="name" required value="<?= e($item['name'] ?? '') ?>">
      </label>
      <?= translationInput('name', 'Ürün adı', $id ? contentText('products',$id,'name','') : '') ?>
      <label>URL (slug)
        <input name="slug" value="<?= e($item['slug'] ?? '') ?>" placeholder="cilekli-cheesecake">
        <small class="form-help">Boş bırakırsanız otomatik oluşur.</small>
      </label>
      <label>Kategori / Alt Kategori
        <select name="category_id">
          <option value="0">Seçiniz</option>
          <?php foreach ($parentCats as $pc): ?>
            <optgroup label="<?= e(contentText('categories',(int)$pc['id'],'name',$pc['name'])) ?>">
              <option value="<?= (int)$pc['id'] ?>" <?= ((int)($item['category_id'] ?? 0) === (int)$pc['id']) ? 'selected' : '' ?>>
                <?= e(contentText('categories',(int)$pc['id'],'name',$pc['name'])) ?> (Ana)
              </option>
              <?php foreach (($catsByParent[(int)$pc['id']] ?? []) as $sc): ?>
                <option value="<?= (int)$sc['id'] ?>" <?= ((int)($item['category_id'] ?? 0) === (int)$sc['id']) ? 'selected' : '' ?>>
                  ↳ <?= e(contentText('categories',(int)$sc['id'],'name',$sc['name'])) ?>
                </option>
              <?php endforeach; ?>
            </optgroup>
          <?php endforeach; ?>
          <?php
          // Parent'sız kalan (eski) kategoriler
          $orphan = array_filter($cats, fn($c) => !empty($c['parent_id']) && !isset($catsByParent[0]) || (empty($c['parent_id']) && !in_array($c, $parentCats, true)));
          // Basit: parent_id dolu ama üstü listede yoksa
          foreach ($cats as $c) {
              $pid = (int)($c['parent_id'] ?? 0);
              if ($pid > 0 && !array_filter($parentCats, fn($p) => (int)$p['id'] === $pid)) {
                  echo '<option value="'.(int)$c['id'].'" '.(((int)($item['category_id']??0)===(int)$c['id'])?'selected':'').'>'.e(contentText('categories',(int)$c['id'],'name',$c['name'])).'</option>';
              }
          }
          ?>
        </select>
      </label>
      <label>Fiyat (₺)
        <input name="price" type="text" value="<?= e(isset($item['price']) ? number_format((float)$item['price'], 2, '.', '') : '0') ?>">
      </label>
      <label>Rozet (opsiyonel)
        <input name="badge" value="<?= e($item['badge'] ?? '') ?>" placeholder="Yeni, Popüler, Vegan...">
      </label>
      <?= translationInput('badge', 'Rozet', $id ? contentText('products',$id,'badge','') : '') ?>
      <label>Sipariş Linki (Getir / Trendyol / Yemeksepeti vb.)
        <input name="order_link" type="url" value="<?= e($item['order_link'] ?? '') ?>" placeholder="https://...">
        <small class="form-help">Doluysa ürün sayfasında "Sipariş Ver" butonu çıkar.</small>
      </label>
      <label>Sıra
        <input name="sort_order" type="number" value="<?= (int)($item['sort_order'] ?? 0) ?>">
      </label>
      <label class="checkbox-label">
        <input type="checkbox" name="active" value="1" <?= !isset($item) || !empty($item['active']) ? 'checked' : '' ?>> Aktif
      </label>
    </div>

    <label>Açıklama
      <textarea name="description" rows="4"><?= e($item['description'] ?? '') ?></textarea>
    </label>

    <?= translationInput('description', 'Açıklama', $id ? contentText('products',$id,'description','') : '', true, 4) ?>

    <label>Görsel
      <input type="file" name="image" accept="image/*">
      <?php if (!empty($item['image'])): ?>
        <div class="current-image"><img src="/<?= e($item['image']) ?>" alt="" style="max-height:120px;margin-top:8px;border-radius:8px"></div>
      <?php endif; ?>
    </label>

    <hr style="margin:28px 0;border:0;border-top:1px solid #e5e5e5">

    
    <hr style="margin:28px 0;border:0;border-top:1px solid #e5e5e5">
    <h3 style="margin-bottom:8px;font-size:16px">Ürüne özel sipariş linkleri</h3>
    <p class="form-help" style="margin-bottom:14px">
      Bu linkler <strong>sadece bu ürün sayfasında</strong> görünür. /delivery sayfasındaki partnerlerden bağımsızdır.
      Örn: Trendyol ürün linki, Shopier ürün linki.
    </p>
    <div id="ol-wrap">
      <?php
        $olRows = $orderLinks ?: [['name'=>'','url'=>'','color'=>'#006241','logo'=>'']];
        foreach ($olRows as $i => $ol):
      ?>
      <div class="ol-row form-grid" style="grid-template-columns:1fr 1.4fr 100px 1fr auto;gap:10px;margin-bottom:12px;align-items:end">
        <label>Platform adı
          <input name="ol_name[]" value="<?= e($ol['name'] ?? '') ?>" placeholder="Trendyol">
        </label>
        <label>Ürün linki
          <input name="ol_url[]" type="url" value="<?= e($ol['url'] ?? '') ?>" placeholder="https://...">
        </label>
        <label>Renk
          <input name="ol_color[]" type="color" value="<?= e($ol['color'] ?? '#006241') ?>">
        </label>
        <label>Logo
          <input type="file" name="ol_logo_<?= (int)$i ?>" accept="image/*">
          <input type="hidden" name="ol_old_logo[]" value="<?= e($ol['logo'] ?? '') ?>">
          <?php if (!empty($ol['logo'])): ?>
            <img src="/<?= e($ol['logo']) ?>" alt="" style="height:28px;margin-top:4px">
          <?php endif; ?>
        </label>
        <button type="button" class="btn-secondary" onclick="this.closest('.ol-row').remove()">Sil</button>
      </div>
      <?php endforeach; ?>
    </div>
    <button type="button" class="btn-secondary" id="ol-add" style="margin-bottom:20px">+ Link ekle</button>
    <script>
    (function(){
      let i = <?= count($olRows) ?>;
      document.getElementById('ol-add')?.addEventListener('click', function(){
        const wrap = document.getElementById('ol-wrap');
        const div = document.createElement('div');
        div.className = 'ol-row form-grid';
        div.style.cssText = 'grid-template-columns:1fr 1.4fr 100px 1fr auto;gap:10px;margin-bottom:12px;align-items:end';
        div.innerHTML = `
          <label>Platform adı<input name="ol_name[]" placeholder="Trendyol"></label>
          <label>Ürün linki<input name="ol_url[]" type="url" placeholder="https://..."></label>
          <label>Renk<input name="ol_color[]" type="color" value="#006241"></label>
          <label>Logo<input type="file" name="ol_logo_${i}" accept="image/*"><input type="hidden" name="ol_old_logo[]" value=""></label>
          <button type="button" class="btn-secondary" onclick="this.closest('.ol-row').remove()">Sil</button>`;
        wrap.appendChild(div);
        i++;
      });
    })();
    </script>

    <h3 style="margin-bottom:12px;font-size:16px">Ürün Özellikleri (İçindekiler, Alerjen, Kalori vb.)</h3>
    <p class="form-help" style="margin-bottom:16px">Tablo olarak ürün sayfasında gösterilir. Örn: İçindekiler <i class="fa-solid fa-arrow-right"></i> Çikolata, un, süt... | Alerjen <i class="fa-solid fa-arrow-right"></i> Gluten, süt</p>

    <div id="attrs-wrap">
      <?php if ($attrs): foreach ($attrs as $a): ?>
        <div class="attr-row form-grid" style="grid-template-columns:repeat(2,minmax(0,1fr)) auto;gap:12px;margin-bottom:10px;align-items:end">
          <label>Özellik adı
            <input name="attr_key[]" value="<?= e($a['attr_key']) ?>" placeholder="İçindekiler">
          </label>
          <label>Değer
            <input name="attr_value[]" value="<?= e($a['attr_value']) ?>" placeholder="Çikolata, un, süt, yumurta">
          </label>
          <label>Attribute name (English)
            <input name="en_attr_key[]" value="<?= e(contentText('product_attributes',(int)$a['id'],'attr_key','')) ?>" placeholder="Ingredients">
          </label>
          <label>Value (English)
            <input name="en_attr_value[]" value="<?= e(contentText('product_attributes',(int)$a['id'],'attr_value','')) ?>" placeholder="Chocolate, flour, milk, eggs">
          </label>
          <button type="button" class="btn danger remove-attr" style="height:42px">Sil</button>
        </div>
      <?php endforeach; else: ?>
        <div class="attr-row form-grid" style="grid-template-columns:repeat(2,minmax(0,1fr)) auto;gap:12px;margin-bottom:10px;align-items:end">
          <label>Özellik adı<input name="attr_key[]" value="" placeholder="İçindekiler"></label>
          <label>Değer<input name="attr_value[]" value="" placeholder="Çikolata, un, süt, yumurta"></label>
          <label>Attribute name (English)<input name="en_attr_key[]" value="" placeholder="Ingredients"></label>
          <label>Value (English)<input name="en_attr_value[]" value="" placeholder="Chocolate, flour, milk, eggs"></label>
          <button type="button" class="btn danger remove-attr" style="height:42px">Sil</button>
        </div>
      <?php endif; ?>
    </div>
    <button type="button" id="add-attr" class="btn" style="margin-top:8px">+ Özellik Ekle</button>

    <div class="form-actions" style="margin-top:28px">
      <button type="submit" class="btn primary">Kaydet</button>
      <a href="/admin/products" class="btn">İptal</a>
    </div>
  </form>
</div>

<script>
document.getElementById('add-attr').addEventListener('click', function() {
  const wrap = document.getElementById('attrs-wrap');
  const row = document.createElement('div');
  row.className = 'attr-row form-grid';
  row.style.cssText = 'grid-template-columns:repeat(2,minmax(0,1fr)) auto;gap:12px;margin-bottom:10px;align-items:end';
  row.innerHTML = `
    <label>Özellik adı<input name="attr_key[]" value="" placeholder="İçindekiler"></label>
    <label>Değer<input name="attr_value[]" value="" placeholder="Çikolata, un, süt, yumurta"></label>
    <label>Attribute name (English)<input name="en_attr_key[]" value="" placeholder="Ingredients"></label>
    <label>Value (English)<input name="en_attr_value[]" value="" placeholder="Chocolate, flour, milk, eggs"></label>
    <button type="button" class="btn danger remove-attr" style="height:42px">Sil</button>
  `;
  wrap.appendChild(row);
});
document.getElementById('attrs-wrap').addEventListener('click', function(e) {
  if (e.target.classList.contains('remove-attr')) {
    e.target.closest('.attr-row').remove();
  }
});
</script>
<?php require __DIR__ . '/partials/footer.php'; ?>
