<?php


include "config.php";


if (!isset($_SESSION["user_id"])) {
  header("Location: login.php", true, 303);
  exit;
}


$stmt = $pdo->prepare("SELECT name, role FROM users WHERE id = :id");
$stmt->execute([":id" => $_SESSION["user_id"]]);
$me = $stmt->fetch();

if (!$me || $me["role"] !== "admin") {
  http_response_code(403);
  include "includes/header.php";
  echo '<main class="guide"><h1>403 — доступ запрещён</h1>'
     . '<p>Раздел доступен только администраторам.</p></main>';
  include "includes/footer.php";
  exit;
}

$flash = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
  ay_csrf_check();
  $action = $_POST["action"] ?? "";

  if ($action === "set_role") {
    $userId  = (int)($_POST["id"] ?? 0);
    $newRole = $_POST["role"] ?? "";
    if (in_array($newRole, ["user", "admin"], true) && $userId !== (int)$_SESSION["user_id"]) {
      $pdo->prepare("UPDATE users SET role = :r WHERE id = :id")
          ->execute([":r" => $newRole, ":id" => $userId]);
      $flash = "Роль пользователя №$userId изменена на $newRole.";
    }
  }

  if ($action === "delete_user") {
    $userId = (int)($_POST["id"] ?? 0);
    if ($userId !== (int)$_SESSION["user_id"]) {
      $pdo->prepare("DELETE FROM users WHERE id = :id")->execute([":id" => $userId]);
      $flash = "Пользователь №$userId удалён.";
    }
  }

  if ($action === "add_book") {
    $title  = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $year   = (int)($_POST["year"] ?? 0);
    if ($title !== "" && $author !== "" && $year >= 1450 && $year <= 2100) {
      $pdo->prepare("INSERT INTO books (title, author, year) VALUES (:t, :a, :y)")
          ->execute([":t" => $title, ":a" => $author, ":y" => $year]);
      $flash = "Книга добавлена.";
    }
  }

  if ($action === "delete_book") {
    $bookId = (int)($_POST["id"] ?? 0);
    $pdo->prepare("DELETE FROM books WHERE id = :id")->execute([":id" => $bookId]);
    $flash = "Книга №$bookId удалена.";
  }
}


$users = $pdo->query("SELECT id, name, email, role FROM users ORDER BY id")->fetchAll();
$books = $pdo->query("SELECT id, title, author, year FROM books ORDER BY id")->fetchAll();
$authors = $pdo->query("SELECT DISTINCT author FROM books ORDER BY author")->fetchAll();

include "includes/header.php";
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Управление — Новый навык</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <main class="guide" id="main">
      <h1>Управление</h1>
      <p class="notice">Здравствуйте, <?php echo htmlspecialchars($me["name"], ENT_QUOTES, "UTF-8"); ?>.
        <?php if ($flash !== "") { echo htmlspecialchars($flash, ENT_QUOTES, "UTF-8"); } ?></p>

      <h2>Пользователи</h2>
      <?php foreach ($users as $u) { ?>
      <form class="form" action="admin.php" method="post">
        <?php echo ay_csrf_field(); ?>
        <input type="hidden" name="action" value="set_role" />
        <input type="hidden" name="id" value="<?php echo (int)$u["id"]; ?>" />
        <strong><?php echo htmlspecialchars($u["name"], ENT_QUOTES, "UTF-8"); ?></strong>
        (<?php echo htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8"); ?>) —
        роль: <?php echo htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8"); ?>
        <?php if ((int)$u["id"] !== (int)$_SESSION["user_id"]) { ?>
        <select name="role">
          <option value="user">user</option>
          <option value="admin">admin</option>
        </select>
        <button>Сменить роль</button>
        <?php } ?>
      </form>
      <?php } ?>

      <h2>Книги</h2>
      <table>
        <tr><th>id</th><th>Название</th><th>Автор</th><th>Год</th><th></th></tr>
        <?php foreach ($books as $b) { ?>
        <tr>
          <td><?php echo (int)$b["id"]; ?></td>
          <td><?php echo htmlspecialchars($b["title"], ENT_QUOTES, "UTF-8"); ?></td>
          <td><?php echo htmlspecialchars($b["author"], ENT_QUOTES, "UTF-8"); ?></td>
          <td><?php echo (int)$b["year"]; ?></td>
          <td>
            <form action="admin.php" method="post" style="display:inline">
              <?php echo ay_csrf_field(); ?>
              <input type="hidden" name="action" value="delete_book" />
              <input type="hidden" name="id" value="<?php echo (int)$b["id"]; ?>" />
              <button>Удалить</button>
            </form>
          </td>
        </tr>
        <?php } ?>
      </table>

      <form class="form" action="admin.php" method="post">
        <?php echo ay_csrf_field(); ?>
        <input type="hidden" name="action" value="add_book" />
        <label> Название <input type="text" name="title" maxlength="200" /></label>
        <label> Автор <input type="text" name="author" maxlength="100" /></label>
        <label> Год <input type="number" name="year" min="1450" max="2100" /></label>
        <button>Добавить книгу</button>
      </form>

      <p><a href="count_books.php">Число книг по автору</a></p>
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
