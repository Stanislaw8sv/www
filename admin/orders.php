<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$title = 'Заказы — Админ-панель';
require_once __DIR__ . '/_header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
  $id = (int)($_POST['id'] ?? 0);
  $status = (string)($_POST['status'] ?? '');
  $allowed = ['new','processing','shipped','done','canceled'];
  if($id>0 && in_array($status,$allowed,true)){
    $st = db()->prepare("UPDATE orders SET status=? WHERE id=?");
    $st->execute([$status,$id]);
    flashSet('ok','Статус обновлён');
    redirect('/admin/orders');
  }
}

$orders = db()->query("SELECT o.*, u.email AS user_email FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC")->fetchAll();
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/admin">Админ-панель</a> / Заказы</div>
      <h1>Заказы</h1>
    </div>
  </div>

  <div class="card panel" data-reveal>
    <?php if(!$orders): ?>
      <div class="alert">Пока нет заказов.</div>
    <?php else: ?>
      <table class="table">
        <thead><tr><th>№</th><th>Покупатель</th><th>Контакты</th><th>Сумма</th><th>Оплата</th><th>Статус</th><th>Дата</th></tr></thead>
        <tbody>
          <?php foreach($orders as $o): ?>
            <tr>
              <td><b>#<?= (int)$o['id'] ?></b></td>
              <td>
                <div style="font-weight:700"><?= e((string)$o['customer_name']) ?></div>
                <div class="muted" style="font-size:12px"><?= $o['user_email'] ? e((string)$o['user_email']) : 'без аккаунта' ?></div>
              </td>
              <td>
                <div><?= e((string)$o['phone']) ?></div>
                <div class="muted" style="font-size:12px;max-width:280px"><?= e((string)$o['address']) ?></div>
              </td>
              <td><?= money((int)$o['total_rub']) ?></td>
              <td><span class="pill"><?= e((string)$o['payment_method']) ?></span></td>
              <td>
                <form method="post" action="<?= BASE_URL ?>/admin/orders" style="display:flex;gap:8px;align-items:center">
                  <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                  <select name="status">
                    <?php foreach(['new','processing','shipped','done','canceled'] as $s): ?>
                      <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= e(orderStatusLabel($s)) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="btn" type="submit">Сохранить</button>
                </form>
              </td>
              <td class="muted"><?= e((string)$o['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
