<?php


include "config.php";


if (!isset($_SESSION["user_id"])) {
  header("Location: login.php", true, 303);
  exit;
}

$flash = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
  ay_csrf_check();
  $action = $_POST["action"] ?? "";

  if ($action === "add") {
    $bookId = (int)($_POST["book_id"] ?? 0);
    if ($bookId > 0) {
      
      $stmt = $pdo->prepare(
        "SELECT id FROM saved_books WHERE user_id = :u AND book_id = :b"
      );
      $stmt->execute([":u" => $_SESSION["user_id"], ":b" => $bookId]);
      if (!$stmt->fetch()) {
        $stmt = $pdo->prepare(
          "INSERT INTO saved_books (user_id, book_id) VALUES (:u, :b)"
        );
        $stmt->execute([":u" => $_SESSION["user_id"], ":b" => $bookId]);
        $flash = "Книга добавлена в избранное.";
      } else {
        $flash = "Эта книга уже в избранном.";
      }
    }
  }

  if ($action === "remove") {
    $savedId = (int)($_POST["id"] ?? 0);
    
    $stmt = $pdo->prepare(
      "DELETE FROM saved_books WHERE id = :id AND user_id = :u"
    );
    $stmt->execute([":id" => $savedId, ":u" => $_SESSION["user_id"]]);
    $flash = "Книга убрана из избранного.";
  }
}


$stmt = $pdo->prepare(
  "SELECT s.id AS saved_id, b.id AS book_id, b.title, b.author, b.year
   FROM saved_books s
   JOIN books b ON b.id = s.book_id
   WHERE s.user_id = :u
   ORDER BY s.id"
);
$stmt->execute([":u" => $_SESSION["user_id"]]);
$saved = $stmt->fetchAll();

$books = $pdo->query(
  "SELECT id, title, author, year FROM books ORDER BY id"
)->fetchAll();

include "includes/header.php";
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Избранное — Новый навык</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <main class="guide" id="main">
      <h1>Избранное</h1>
      <?php if ($flash !== "") { ?>
      <p class="notice"><?php echo htmlspecialchars($flash, ENT_QUOTES, "UTF-8"); ?></p>
      <?php } ?>

      <h2>Мои книги</h2>
      <?php if ($saved === []) { ?>
      <p>Пока пусто. Добавьте книгу из списка ниже.</p>
      <?php } else { ?>
      <table>
        <tr><th>Название</th><th>Автор</th><th>Год</th><th></th></tr>
        <?php foreach ($saved as $row) { ?>
        <tr>
          <td><?php echo htmlspecialchars($row["title"], ENT_QUOTES, "UTF-8"); ?></td>
          <td><?php echo htmlspecialchars($row["author"], ENT_QUOTES, "UTF-8"); ?></td>
          <td><?php echo (int)$row["year"]; ?></td>
          <td>
            <form action="saved.php" method="post" style="display:inline">
              <?php echo ay_csrf_field(); ?>
              <input type="hidden" name="action" value="remove" />
              <input type="hidden" name="id" value="<?php echo (int)$row["saved_id"]; ?>" />
              <button>Убрать</button>
            </form>
          </td>
        </tr>
        <?php } ?>
      </table>
      <?php } ?>

      <h2>Добавить из каталога</h2>
      <table>
        <tr><th>Название</th><th>Автор</th><th>Год</th><th></th></tr>
        <?php foreach ($books as $b) { ?>
        <tr>
          <td><?php echo htmlspecialchars($b["title"], ENT_QUOTES, "UTF-8"); ?></td>
          <td><?php echo htmlspecialchars($b["author"], ENT_QUOTES, "UTF-8"); ?></td>
          <td><?php echo (int)$b["year"]; ?></td>
          <td>
            <form action="saved.php" method="post" style="display:inline">
              <?php echo ay_csrf_field(); ?>
              <input type="hidden" name="action" value="add" />
              <input type="hidden" name="book_id" value="<?php echo (int)$b["id"]; ?>" />
              <button>В избранное</button>
            </form>
          </td>
        </tr>
        <?php } ?>
      </table>

      <p><a href="profile.php">Профиль</a></p>
    </main>
    <footer>
      <p>Web-программирование · Учебный проект, 2026</p>
      <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
    </footer>
  </body>
</html>
