<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$admTitle = $title ?? 'Админ‑панель';
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($admTitle) ?></title>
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
      <div class="navlinks" style="display:flex">
        <a href="<?= BASE_URL ?>/admin">Панель</a>
        <a href="<?= BASE_URL ?>/admin/products">Товары</a>
        <a href="<?= BASE_URL ?>/admin/reviews">Отзывы</a>
        <a href="<?= BASE_URL ?>/admin/orders">Заказы</a>
      </div>
      <div class="navright">
        <a class="btn" href="<?= BASE_URL ?>/account">Кабинет</a>
        <a class="btn primary" href="<?= BASE_URL ?>/logout">Выйти</a>
      </div>
    </div>
    <?php $f = flashGet(); if($f): ?>
      <div class="alert <?= $f['type']==='ok'?'ok':'err' ?>" style="margin:0 0 12px;"><?= e($f['msg']) ?></div>
    <?php endif; ?>
  </div>
</div>
<div class="toast" data-toast></div>
