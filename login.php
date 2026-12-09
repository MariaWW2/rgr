<?php


include "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  if (($_POST["logout"] ?? "") === "1") {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php?loggedout=1", true, 303);
    exit;
  }


  ay_csrf_check();

  $email = is_string($_POST["email"] ?? "") ? trim($_POST["email"]) : "";
  $pass  = is_string($_POST["password"] ?? "") ? $_POST["password"] : "";

  $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = :email");
  $stmt->execute([":email" => $email]);
  $row = $stmt->fetch();

  
  if (!$row || !password_verify($pass, $row["password_hash"])) {
    $error = "Неверный email или пароль.";
  } else {
    session_regenerate_id(true); 
    $_SESSION["user_id"] = (int)$row["id"];
    header("Location: profile.php", true, 303);
    exit;
  }
}

include "includes/header.php";
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Вход — Новый навык</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <main class="guide" id="main">
      <h1>Вход</h1>
      <?php if (isset($_GET["registered"])) { ?>
      <p class="notice">Регистрация завершена — войдите.</p>
      <?php } ?>
      <?php if (isset($_GET["loggedout"])) { ?>
      <p class="notice">Вы вышли.</p>
      <?php } ?>
      <?php if ($error !== "") { ?>
      <p class="notice"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
      <?php } ?>
      <form class="form" action="login.php" method="post">
        <?php echo ay_csrf_field(); ?>
        <label> Email
          <input type="email" name="email" />
        </label>
        <label> Пароль
          <input type="password" name="password" />
        </label>
        <button>Войти</button>
      </form>
      <p class="notice">Нет аккаунта? <a href="register.php">Регистрация</a>.</p>
    </main>
    <footer>
      <p>Web-программирование · Учебный проект, 2026</p>
      <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
    </footer>
  </body>
</html>
