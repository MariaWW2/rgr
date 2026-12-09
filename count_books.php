<?php


include "config.php";

$author = "";
if (isset($_GET["author"]) && is_string($_GET["author"])) {
  $author = trim($_GET["author"]);
}
$count = null;
$authors = $pdo->query("SELECT DISTINCT author FROM books ORDER BY author")->fetchAll();

if ($author !== "") {
  $stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM books WHERE author = :a");
  $stmt->execute([":a" => $author]);
  $count = (int)$stmt->fetch()["cnt"];
}

include "includes/header.php";
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Число книг по автору — Новый навык</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <main class="guide" id="main">
      <h1>Число книг по автору</h1>
      <form class="form" action="count_books.php" method="get">
        <label> Автор
          <select name="author">
            <option value="">— выберите —</option>
            <?php foreach ($authors as $a) { ?>
            <option value="<?php echo htmlspecialchars($a["author"], ENT_QUOTES, "UTF-8"); ?>"
              <?php if ($a["author"] === $author) { echo "selected"; } ?>>
              <?php echo htmlspecialchars($a["author"], ENT_QUOTES, "UTF-8"); ?>
            </option>
            <?php } ?>
          </select>
        </label>
        <button>Показать</button>
      </form>
      <?php if ($count !== null) { ?>
      <p class="notice">Книг автора «<?php echo htmlspecialchars($author, ENT_QUOTES, "UTF-8"); ?>»: <strong><?php echo $count; ?></strong>.</p>
      <?php } ?>
      </main>
    <footer>
      <p>Web-программирование · Учебный проект, 2026</p>
      <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
    </footer>
  </body>
</html>
