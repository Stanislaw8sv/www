<?php
require_once __DIR__ . '/functions.php';
$f = flashGet();
$q = trim((string)($_GET['q'] ?? ''));
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'КомпМаркет') ?></title>
  <link rel="icon" href="<?= BASE_URL ?>/assets/img/logo.svg">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
</head>
<body>
<div class="topbar">
  <div class="container">
    <div class="nav">
      <a class="brand" href="<?= BASE_URL ?>/">
        <img src="<?= BASE_URL ?>/assets/img/logo.svg" alt="КомпМаркет">
      </a>

      <div class="navpanel" data-navpanel>
        <div class="navlinks">
          <a href="<?= BASE_URL ?>/catalog">Каталог</a>
          <a href="<?= BASE_URL ?>/cart">Корзина</a>
          <a href="<?= BASE_URL ?>/account">Личный кабинет</a>
          <?php if(isAdmin()): ?>
            <a href="<?= BASE_URL ?>/admin" class="adminLink">Админ-панель</a>
          <?php endif; ?>
        </div>

        <form class="search" action="<?= BASE_URL ?>/catalog" method="get">
          <input name="q" value="<?= e($q) ?>" placeholder="Поиск по товарам">
          <button class="btn" type="submit">Найти</button>
        </form>
      </div>

      <div class="navright">
        <a class="btn" href="<?= BASE_URL ?>/cart">Корзина <span class="badge"><?= cartCount() ?></span></a>
        <?php if(isLogged()): ?>
          <a class="btn primary" href="<?= BASE_URL ?>/account"><?= e((string)user()['name']) ?></a>
        <?php else: ?>
          <a class="btn primary" href="<?= BASE_URL ?>/login">Войти</a>
        <?php endif; ?>
      </div>

      <button class="menuBtn" type="button" data-menu-btn aria-label="Меню" aria-expanded="false">
        <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
          <path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </button>
    </div></div>
    <?php if($f): ?>
      <div class="alert <?= $f['type']==='ok'?'ok':'err' ?>" style="margin:0 0 12px;"><?= e($f['msg']) ?></div>
    <?php endif; ?>
  </div>
</div>
<div class="toast" data-toast></div>
