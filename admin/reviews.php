<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$title = 'Отзывы — Админ-панель';
require_once __DIR__ . '/_header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $action = (string)($_POST['action'] ?? '');
  $id = (int)($_POST['id'] ?? 0);
  if($id>0){
    if($action==='approve'){
      $st = db()->prepare("UPDATE reviews SET status='approved' WHERE id=?");
      $st->execute([$id]);
      flashSet('ok','Отзыв одобрен');
      redirect('/admin/reviews');
    }
    if($action==='reject'){
      $st = db()->prepare("UPDATE reviews SET status='rejected' WHERE id=?");
      $st->execute([$id]);
      flashSet('ok','Отзыв отклонён');
      redirect('/admin/reviews');
    }
    if($action==='delete'){
      $st = db()->prepare("DELETE FROM reviews WHERE id=?");
      $st->execute([$id]);
      flashSet('ok','Отзыв удалён');
      redirect('/admin/reviews');
    }
  }
}

$filter = (string)($_GET['status'] ?? 'pending');
$allowed = ['pending','approved','rejected','all'];
if(!in_array($filter,$allowed,true)) $filter='pending';

$sql = "SELECT r.*, p.name AS product_name, u.name AS user_name FROM reviews r JOIN products p ON p.id=r.product_id JOIN users u ON u.id=r.user_id";
$params = [];
if($filter !== 'all'){
  $sql .= " WHERE r.status=?";
  $params[] = $filter;
}
$sql .= " ORDER BY r.created_at DESC";
$st = db()->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/admin">Админ-панель</a> / Отзывы</div>
      <h1>Отзывы</h1>
    </div>
    <div class="pills">
      <a class="pill <?= $filter==='pending'?'active':'' ?>" href="<?= BASE_URL ?>/admin/reviews?status=pending">На модерации</a>
      <a class="pill <?= $filter==='approved'?'active':'' ?>" href="<?= BASE_URL ?>/admin/reviews?status=approved">Одобрены</a>
      <a class="pill <?= $filter==='rejected'?'active':'' ?>" href="<?= BASE_URL ?>/admin/reviews?status=rejected">Отклонены</a>
      <a class="pill <?= $filter==='all'?'active':'' ?>" href="<?= BASE_URL ?>/admin/reviews?status=all">Все</a>
    </div>
  </div>

  <div class="card panel" data-reveal>
    <?php if(!$rows): ?>
      <div class="alert">Нет отзывов.</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>Товар</th><th>Пользователь</th><th>Оценка</th><th>Текст</th><th>Статус</th><th>Дата</th><th></th></tr></thead>
        <tbody>
          <?php foreach($rows as $r): ?>
            <tr>
              <td><?= e((string)$r['product_name']) ?></td>
              <td><?= e((string)$r['user_name']) ?></td>
              <td><b><?= (int)$r['rating'] ?>/5</b></td>
              <td style="max-width:420px;white-space:pre-wrap"><?= e((string)$r['text']) ?></td>
              <td><span class="pill"><?= e(reviewStatusLabel((string)$r['status'])) ?></span></td>
              <td class="muted"><?= e((string)$r['created_at']) ?></td>
              <td>
                <div class="actions">
                  <?php if($r['status']!=='approved'): ?>
                    <form method="post" action="<?= BASE_URL ?>/admin/reviews">
                      <input type="hidden" name="action" value="approve">
                      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                      <button class="btn primary" type="submit">Одобрить</button>
                    </form>
                  <?php endif; ?>
                  <?php if($r['status']!=='rejected'): ?>
                    <form method="post" action="<?= BASE_URL ?>/admin/reviews">
                      <input type="hidden" name="action" value="reject">
                      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                      <button class="btn" type="submit">Отклонить</button>
                    </form>
                  <?php endif; ?>
                  <form method="post" action="<?= BASE_URL ?>/admin/reviews" onsubmit="return confirm('Удалить отзыв?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button class="btn danger" type="submit">Удалить</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
