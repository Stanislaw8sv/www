<?php
require_once __DIR__ . '/includes/auth.php';
$title = 'Регистрация — КомпМаркет';

if(isLogged()) redirect('/account');

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim((string)($_POST['name'] ?? ''));
  $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
  $password = (string)($_POST['password'] ?? '');
  $res = authRegister($name,$email,$password);
  if($res['ok']){
    flashSet('ok','Аккаунт создан');
    redirect('/account');
  } else {
    flashSet('err',$res['msg']);
    redirect('/register');
  }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / Регистрация</div>
      <h1>Регистрация</h1>
    </div>
  </div>

  <div class="card panel" style="max-width:560px" data-reveal>
    <form class="form" method="post">
      <div class="row">
        <div class="field">
          <label>Имя</label>
          <input name="name" required placeholder="Иван">
        </div>
        <div class="field">
          <label>Email</label>
          <input name="email" type="email" required placeholder="name@example.com">
        </div>
      </div>
      <div class="field">
        <label>Пароль</label>
        <input name="password" type="password" required placeholder="минимум 6 символов">
      </div>
      <button class="btn primary" type="submit">Создать аккаунт</button>
      <div class="muted">Уже зарегистрированы? <a href="<?= BASE_URL ?>/login" style="text-decoration:underline">Вход</a></div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
