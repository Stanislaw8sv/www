<?php
require_once __DIR__ . '/includes/auth.php';
$title = 'Вход — КомпМаркет';

if(isLogged()) redirect('/account');

if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
  $password = (string)($_POST['password'] ?? '');
  if(authAttempt($email,$password)){
    flashSet('ok','Вы вошли в аккаунт');
    redirect('/account');
  } else {
    flashSet('err','Неверный email или пароль');
    redirect('/login');
  }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / Вход</div>
      <h1>Вход</h1>
    </div>
  </div>

  <div class="card panel" style="max-width:520px" data-reveal>
    <form class="form" method="post">
      <div class="field">
        <label>Email</label>
        <input name="email" type="email" required placeholder="name@example.com">
      </div>
      <div class="field">
        <label>Пароль</label>
        <input name="password" type="password" required placeholder="******">
      </div>
      <button class="btn primary" type="submit">Войти</button>
      <div class="muted">Нет аккаунта? <a href="<?= BASE_URL ?>/register" style="text-decoration:underline">Регистрация</a></div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
