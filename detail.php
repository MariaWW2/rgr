<?php


include "config.php";
include "data/info.php"; 


$raw = $_GET["id"] ?? "";
if (!is_string($raw) || !preg_match('/^\d+$/', $raw) || (int)$raw < 1) {
  http_response_code(404);
  include "includes/header.php";
  echo '<main class="guide"><h1>404 — запись не найдена</h1>'
     . '<p>Такой записи в каталоге нет. '
     . '<a href="catalog.php">Вернуться в каталог</a></p></main>';
  include "includes/footer.php";
  exit;
}
$id = (int)$raw;


$stmt = $pdo->prepare(
  "SELECT id, title, content, created_at, author FROM books WHERE id = :id"
);
$stmt->execute([":id" => $id]);
$item = $stmt->fetch();

if (!$item) {
  http_response_code(404);
  include "includes/header.php";
  echo '<main class="guide"><h1>404 — запись не найдена</h1>'
     . '<p>Запись №' . $id . ' не найдена — возможно, она уже удалена. '
     . '<a href="catalog.php">Вернуться в каталог</a></p></main>';
  include "includes/footer.php";
  exit;
}


if (!isset($_SESSION["csrf"])) {
  $_SESSION["csrf"] = bin2hex(random_bytes(16));
}

include "includes/header.php";
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8"); ?> — Новый навык</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <?php // шапка уже подключена выше ?>
    <main class="guide" id="main">
      <p class="meta">
        <a href="catalog.php">← Назад к каталогу</a>
      </p>

      <article class="card">
        <span class="tag"><?php echo htmlspecialchars($item["author"], ENT_QUOTES, "UTF-8"); ?></span>
        <h1><?php echo htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8"); ?></h1>
        <p class="meta">
          <time datetime="<?php echo htmlspecialchars($item["created_at"], ENT_QUOTES, "UTF-8"); ?>">
            <?php echo ay_format_date($item["created_at"]); ?>
          </time>
        </p>

        <?php  ?>
        <div class="prose">
          <?php echo htmlspecialchars($item["content"], ENT_QUOTES, "UTF-8"); ?>
        </div>

        <form action="saved.php" method="post">
          <input type="hidden" name="csrf"
            value="<?php echo htmlspecialchars($_SESSION["csrf"], ENT_QUOTES, "UTF-8"); ?>" />
          <input type="hidden" name="id" value="<?php echo (int)$item["id"]; ?>" />
          <input type="hidden" name="action" value="add" />
          <button>Добавить в избранное</button>
        </form>
      </article>

      <p class="notice">
        Запись №<?php echo (int)$item["id"]; ?>.
        Смотреть <a href="catalog.php">все записи каталога</a> или
        <a href="saved.php">избранное</a>.
      </p>
    </main>
    <footer>
    
      <p>Web-программирование · Учебный проект, 2026</p>
      <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
    </footer>
  </body>
</html>
