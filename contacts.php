<?php


include "config.php";

$contacts = $pdo->query(
  "SELECT id, name, email, phone FROM contacts ORDER BY id"
)->fetchAll();
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Контакты — Новый навык</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <?php include "includes/header.php"; ?>
    <main class="guide" id="main">
      <h1>Контакты</h1>
      <p class="prose">
        Мы рядом: приходите на консультацию, пишите или звоните — отвечаем в будни
        с 9:00 до 18:00.
      </p>
      <div class="grid">
        <?php foreach ($contacts as $c) { ?>
        <div class="card">
          <h2><?php echo htmlspecialchars($c["name"], ENT_QUOTES, "UTF-8"); ?></h2>
          <p class="meta">
            <?php echo htmlspecialchars($c["phone"], ENT_QUOTES, "UTF-8"); ?>
          </p>
          <p>
            <a href="mailto:<?php echo htmlspecialchars($c["email"], ENT_QUOTES, "UTF-8"); ?>">
              <?php echo htmlspecialchars($c["email"], ENT_QUOTES, "UTF-8"); ?>
            </a>
          </p>
        </div>
        <?php } ?>
      </div>
      <h2>Как нас найти</h2>
      <p class="prose">
        Уфа, ул. Учебная, 1, кабинет 305. Второй этаж, направо от лестницы.
      </p>
      <p class="notice">
        Учебный HTML-макет. Форма обратной связи заработает после интеграции PHP.
        <a href="README.php">Инструкция</a>.
      </p>
    </main>
    <footer>
    
      <p>Web-программирование · Учебный проект, 2026</p>
      <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
    </footer>
  </body>
</html>
