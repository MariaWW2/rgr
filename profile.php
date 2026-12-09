<?php


include "config.php";

if (!isset($_SESSION["user_id"])) {
  header("Location: login.php", true, 303);
  exit;
}

$stmt = $pdo->prepare("SELECT name, email, role FROM users WHERE id = :id");
$stmt->execute([":id" => $_SESSION["user_id"]]);
$user = $stmt->fetch();

if (!$user) {
  
  $_SESSION = [];
  session_destroy();
  header("Location: login.php", true, 303);
  exit;
}

include "includes/header.php";
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Личный профиль — Новый навык</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <main class="guide" id="main">
      <h1>Личный профиль</h1>
      <p class="notice">Вы вошли. Данные — из таблицы users по id вашей сессии.</p>
      <dl>
        <dt>Имя</dt>
        <dd><?php echo htmlspecialchars($user["name"], ENT_QUOTES, "UTF-8"); ?></dd>
        <dt>Email</dt>
        <dd><?php echo htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8"); ?></dd>
        <dt>Роль</dt>
        <dd><?php echo htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8"); ?></dd>
      </dl>
      <p><a href="saved.php">Избранное</a></p>
      <form class="form" action="login.php" method="post">
        <?php echo ay_csrf_field(); ?>
        <input type="hidden" name="logout" value="1" />
        <button>Выйти</button>
      </form>
    </main>
    <footer>
      <p>Web-программирование · Учебный проект, 2026</p>
      <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
    </footer>
  </body>
</html>
