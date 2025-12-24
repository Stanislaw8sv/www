<?php
require_once __DIR__ . '/includes/auth.php';
authLogout();
flashSet('ok','Вы вышли из аккаунта');
redirect('/');
