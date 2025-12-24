<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$editing = $id>0;

$p = ['name'=>'','category'=>'','price_rub'=>0,'stock_qty'=>0,'description'=>'','image'=>''];
if($editing){
  $st = db()->prepare("SELECT * FROM products WHERE id=? LIMIT 1");
  $st->execute([$id]);
  $p = $st->fetch();
  if(!$p){
    flashSet('err','Товар не найден');
    redirect('/admin/products');
  }
}

$title = ($editing ? 'Изменить товар' : 'Добавить товар') . ' — Админ‑панель';
require_once __DIR__ . '/_header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim((string)($_POST['name'] ?? ''));
  $category = trim((string)($_POST['category'] ?? ''));
  $price = max(0, (int)($_POST['price_rub'] ?? 0));
  $stock = max(0, (int)($_POST['stock_qty'] ?? 0));
  $desc = trim((string)($_POST['description'] ?? ''));
  if($name==='' || $category===''){
    flashSet('err','Заполните название и категорию');
    redirect('/admin/product_edit' . ($editing ? ('?id='.$id) : ''));
  }

  $newImage = null;
  if(!empty($_FILES['image'])){
    $newImage = saveUploadedProductImage($_FILES['image']);
  }

  if($editing){
    if($newImage){
      $old = (string)($p['image'] ?? '');
      if($old){
        $path = UPLOAD_DIR_PRODUCTS . '/' . $old;
        if(is_file($path)) @unlink($path);
      }
      $st = db()->prepare("UPDATE products SET name=?,category=?,price_rub=?,stock_qty=?,description=?,image=? WHERE id=?");
      $st->execute([$name,$category,$price,$stock,$desc,$newImage,$id]);
    }else{
      $st = db()->prepare("UPDATE products SET name=?,category=?,price_rub=?,stock_qty=?,description=? WHERE id=?");
      $st->execute([$name,$category,$price,$stock,$desc,$id]);
    }
    flashSet('ok','Товар обновлён');
    redirect('/admin/products');
  } else {
    $img = $newImage ?: null;
    $st = db()->prepare("INSERT INTO products (name,category,price_rub,stock_qty,description,image,created_at) VALUES (?,?,?,?,?,?,NOW())");
    $st->execute([$name,$category,$price,$stock,$desc,$img]);
    flashSet('ok','Товар добавлен');
    redirect('/admin/products');
  }
}

$img = $p['image'] ?: 'placeholder.svg';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/admin">Админ‑панель</a> / <a href="<?= BASE_URL ?>/admin/products">Товары</a> / <?= $editing?'Изменение':'Добавление' ?></div>
      <h1><?= $editing?'Изменить товар':'Добавить товар' ?></h1>
    </div>
  </div>

  <div class="twoCol">
    <div class="card panel" data-reveal>
      <form class="form" method="post" enctype="multipart/form-data">
        <div class="field">
          <label>Название</label>
          <input name="name" required value="<?= e((string)$p['name']) ?>">
        </div>
        <div class="row">
          <div class="field">
            <label>Категория</label>
            <input name="category" required value="<?= e((string)$p['category']) ?>">
          </div>
          <div class="field">
            <label>Цена (₽)</label>
            <input name="price_rub" type="number" min="0" required value="<?= (int)$p['price_rub'] ?>">
          </div>
        </div>
        <div class="row">
          <div class="field">
            <label>Остаток</label>
            <input name="stock_qty" type="number" min="0" required value="<?= (int)$p['stock_qty'] ?>">
          </div>
          <div class="field">
            <label>Фото</label>
            <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif,.svg">
          </div>
        </div>
        <div class="field">
          <label>Описание</label>
          <textarea name="description"><?= e((string)$p['description']) ?></textarea>
        </div>
        <div class="actions">
          <button class="btn primary" type="submit"><?= $editing?'Сохранить':'Добавить' ?></button>
          <a class="btn" href="<?= BASE_URL ?>/admin/products">Отмена</a>
        </div>
      </form>
    </div>

  </div>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
