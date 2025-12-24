<?php
declare(strict_types=1);

const BASE_URL = '/www';
const DB_HOST = 'localhost';
const DB_NAME = 'compmarket';
const DB_USER = 'root';
const DB_PASS = '';
const UPLOAD_DIR_PRODUCTS = __DIR__ . '/../uploads/products';
const UPLOAD_URL_PRODUCTS = BASE_URL . '/uploads/products';

date_default_timezone_set('Europe/Moscow');

function db(): PDO {
  static $pdo = null;
  if ($pdo) return $pdo;
  $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
  $pdo = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
  return $pdo;
}

session_start();
