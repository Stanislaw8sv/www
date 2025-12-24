<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

function authAttempt(string $email, string $password): bool {
  $st = db()->prepare("SELECT id,email,name,role,password_hash FROM users WHERE email=? LIMIT 1");
  $st->execute([$email]);
  $u = $st->fetch();
  if(!$u) return false;
  if(!password_verify($password, $u['password_hash'])) return false;
  unset($u['password_hash']);
  $_SESSION['user'] = $u;
  return true;
}

function authRegister(string $name, string $email, string $password): array {
  $email = mb_strtolower(trim($email));
  if($name === '' || $email === '' || mb_strlen($password) < 6){
    return ['ok'=>false,'msg'=>'Проверьте поля: имя, email и пароль (минимум 6 символов)'];
  }
  $st = db()->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
  $st->execute([$email]);
  if($st->fetch()){
    return ['ok'=>false,'msg'=>'Пользователь с таким email уже существует'];
  }
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $st = db()->prepare("INSERT INTO users (name,email,password_hash,role,created_at) VALUES (?,?,?,?,NOW())");
  $st->execute([$name,$email,$hash,'user']);
  $id = (int)db()->lastInsertId();
  $_SESSION['user'] = ['id'=>$id,'email'=>$email,'name'=>$name,'role'=>'user'];
  return ['ok'=>true,'msg'=>''];
}

function authLogout(): void {
  unset($_SESSION['user']);
}
