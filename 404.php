<?php
require_once __DIR__ . '/includes/functions.php';
$title = 'Страница не найдена — КомпМаркет';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="card panel" style="margin-top:20px" data-reveal>
    <div class="kicker">404</div>
    <h1 class="h1" style="margin-top:12px">Страница не найдена</h1>
    <p class="p">Похоже, ссылка неверная или страница была перемещена.</p>
    <div class="actions">
      <a class="btn primary" href="<?= BASE_URL ?>/">На главную</a>
      <a class="btn" href="<?= BASE_URL ?>/catalog">Каталог</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
