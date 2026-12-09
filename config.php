<?php

session_start();


$host = "localhost";
$dbname = "variant_05";
$dbuser = "root";
$dbpass = "root";

try {
  $pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $dbuser,
    $dbpass,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
  );
} catch (PDOException $e) {
  http_response_code(500);
  exit("Ошибка подключения к базе данных.");
}



function ay_csrf_token(): string {
  if (!isset($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(16));
  }
  return $_SESSION["csrf"];
}

function ay_csrf_field(): string {
  return '<input type="hidden" name="csrf" value="'
    . htmlspecialchars(ay_csrf_token(), ENT_QUOTES, "UTF-8") . '" />';
}

function ay_csrf_check(): void {
  $sent = $_POST["csrf"] ?? "";
  if (!is_string($sent) || !hash_equals($_SESSION["csrf"] ?? "", $sent)) {
    http_response_code(403);
    include "includes/header.php";
    echo '<main class="guide"><h1>403 — доступ запрещён</h1>'
       . '<p>Проверка CSRF не пройдена: сессия истекла или запрос подделан. '
       . '<a href="login.php">Начать заново</a></p></main>';
    include "includes/footer.php";
    exit;
  }
}
