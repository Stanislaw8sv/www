<?php
require_once __DIR__ . '/includes/functions.php';
$title = 'Условия — КомпМаркет';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / Условия</div>
      <h1>Условия</h1>
    </div>
  </div>
  <div class="card panel" data-reveal>
    <div style="display:grid;gap:12px">
      <div class="alert">Оформляя заказ, вы подтверждаете корректность контактных данных и адреса доставки.</div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
