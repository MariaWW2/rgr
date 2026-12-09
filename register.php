<?php


include "config.php";


if (isset($_SESSION["user_id"])) {
  header("Location: profile.php", true, 303);
  exit;
}

$errors = [];
$name = $email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  ay_csrf_check();

  $name  = trim($_POST["name"] ?? "");
  $email = strtolower(trim($_POST["email"] ?? ""));
  $pass  = $_POST["password"] ?? "";
  $pass2 = $_POST["password2"] ?? "";

  if ($name === "" || mb_strlen($name) > 80) {
    $errors[] = "Укажите имя (до 80 символов).";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
    $errors[] = "Укажите корректный email (до 120 символов).";
  }
  if (mb_strlen($pass) < 8) {
    $errors[] = "Пароль должен быть не короче 8 символов.";
  }
  if ($pass !== $pass2) {
    $errors[] = "Пароли не совпадают.";
  }

  if ($errors === []) {
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :e");
    $stmt->execute([":e" => $email]);
    if ($stmt->fetch()) {
      $errors[] = "Этот email уже зарегистрирован.";
    } else {
      $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, password_hash, role) VALUES (:n, :e, :p, 'user')"
      );
      $stmt->execute([
        ":n" => $name,
        ":e" => $email,
        ":p" => password_hash($pass, PASSWORD_DEFAULT),
      ]);
      $flash = "Регистрация успешна. Теперь войдите под своим email и паролем.";
      ?>
      <!doctype html>
      <html lang="ru">
        <head>
          <meta charset="utf-8" />
          <meta name="viewport" content="width=device-width, initial-scale=1" />
          <title>Регистрация — Новый навык</title>
          <link rel="stylesheet" href="styles.css" />
        </head>
        <body>
          <main class="guide" id="main">
            <h1>Регистрация</h1>
            <p class="notice"><?php echo htmlspecialchars($flash, ENT_QUOTES, "UTF-8"); ?></p>
            <p><a href="login.php">Перейти ко входу</a></p>
          </main>
          <footer>
            <p>Web-программирование · Учебный проект, 2026</p>
            <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
          </footer>
        </body>
      </html>
      <?php
      exit;
    }
  }
}
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Регистрация — Новый навык</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <main class="guide" id="main">
      <h1>Регистрация</h1>
      <?php foreach ($errors as $e) { ?>
      <p class="error"><?php echo htmlspecialchars($e, ENT_QUOTES, "UTF-8"); ?></p>
      <?php } ?>
      <form class="form" action="register.php" method="post">
        <?php echo ay_csrf_field(); ?>
        <label> Имя
          <input type="text" name="name" maxlength="80" required
                 value="<?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>" />
        </label>
        <label> Email
          <input type="email" name="email" maxlength="120" required
                 value="<?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?>" />
        </label>
        <label> Пароль
          <input type="password" name="password" minlength="8" required />
        </label>
        <label> Повторите пароль
          <input type="password" name="password2" minlength="8" required />
        </label>
        <button>Зарегистрироваться</button>
      </form>
      <p>Уже есть аккаунт? <a href="login.php">Вход</a></p>
    </main>
    <footer>
      <p>Web-программирование · Учебный проект, 2026</p>
      <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
    </footer>
  </body>
</html>
