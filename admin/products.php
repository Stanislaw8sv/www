<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$title = 'Товары — Админ-панель';
require_once __DIR__ . '/_header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $action = (string)($_POST['action'] ?? '');
  $id = (int)($_POST['id'] ?? 0);
  if($action==='delete' && $id>0){
    $st = db()->prepare("SELECT image FROM products WHERE id=?");
    $st->execute([$id]);
    $img = $st->fetch()['image'] ?? '';
    $st = db()->prepare("UPDATE products SET is_active = 0 WHERE id = ?");
    $st->execute([$id]);
    if($img){
      $path = UPLOAD_DIR_PRODUCTS . '/' . $img;
      if(is_file($path)) @unlink($path);
    }
    flashSet('ok','Товар удалён');
    redirect('/admin/products');
  }
}
$products = db()->query("SELECT id,name,category,price_rub,stock_qty,image,created_at FROM products WHERE is_active=1 ORDER BY created_at DESC")->fetchAll();
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/admin">Админ-панель</a> / Товары</div>
      <h1>Товары</h1>
    </div>
    <a class="btn primary" href="<?= BASE_URL ?>/admin/product_edit">Добавить товар</a>
  </div>

  <div class="card panel" data-reveal>
    <table class="table">
      <thead>
        <tr><th>ID</th><th>Товар</th><th>Категория</th><th>Цена</th><th>Остаток</th><th>Дата</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach($products as $p): $img = $p['image'] ?: 'placeholder.svg'; ?>
          <tr>
            <td><?= (int)$p['id'] ?></td>
            <td>
              <div style="display:flex;gap:12px;align-items:center">
                <div style="width:64px;height:46px;border-radius:12px;overflow:hidden;background:#f3f4f6;border:1px solid var(--line)">
                  <img style="width:100%;height:100%;object-fit:cover" src="<?= ($img==='placeholder.svg') ? BASE_URL.'/assets/img/placeholder.svg' : UPLOAD_URL_PRODUCTS.'/'.e($img) ?>" alt="<?= e($p['name']) ?>">
                </div>
                <div>
                  <div style="font-weight:700"><?= e($p['name']) ?></div>
                  <div class="muted" style="font-size:12px">#<?= (int)$p['id'] ?></div>
                </div>
              </div>
            </td>
            <td><?= e($p['category']) ?></td>
            <td><b><?= money((int)$p['price_rub']) ?></b></td>
            <td><?= (int)$p['stock_qty'] ?></td>
            <td class="muted"><?= e((string)$p['created_at']) ?></td>
            <td>
              <div class="actions">
                <a class="btn" href="<?= BASE_URL ?>/admin/product_edit?id=<?= (int)$p['id'] ?>">Изменить</a>
                <form method="post" action="<?= BASE_URL ?>/admin/products" onsubmit="return confirm('Удалить товар?')">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <button class="btn danger" type="submit">Удалить</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
