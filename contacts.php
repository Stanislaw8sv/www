<?php
require_once __DIR__ . '/includes/functions.php';
$title = 'Контакты — КомпМаркет';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / Контакты</div>
      <h1>Контакты</h1>
    </div>
  </div>
  <div class="twoCol">
    <div class="card panel" data-reveal>
      <div style="font-weight:800;font-size:18px">Связаться</div>
      <div class="hr"></div>
      <div style="display:grid;gap:10px">
        <div><span class="muted">Телефон:</span> <b>+7 (952) 765‑12‑03</b></div>
        <div><span class="muted">Email:</span> <b>support@compmarket.ru</b></div>
        <div><span class="muted">График:</span> <b>ежедневно 10:00–21:00</b></div>
      </div>
    </div>
    <div class="card panel" data-reveal>
      <div style="font-weight:800;font-size:18px">Адрес</div>
      <div class="hr"></div>
      <div class="muted">Москва, улица Тверская, дом 7</div>
        <div class="muted"><img style="height:280px;border-radius:16px;border:1px solid var(--line);background:#f3f4f6;margin-top:12px;display:grid;place-items:center"" src="./assets/img/map.jpg" alt=""></div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
