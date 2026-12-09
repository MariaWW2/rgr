<?php

include "config.php";

function respond(int $code, array $data): void {
  http_response_code($code);
  header("Content-Type: application/json; charset=utf-8");
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

$method = $_SERVER["REQUEST_METHOD"];
$action = $_GET["action"] ?? "";



if ($method === "GET") {
  if ($action === "" || $action === "list") {
    $rows = $pdo->query(
      "SELECT id, title, author, year FROM books ORDER BY id"
    )->fetchAll();
    respond(200, ["items" => $rows]);
  }

  
  if ($action === "count_by_author") {
    $author = is_string($_GET["author"] ?? "") ? trim($_GET["author"]) : "";
    if ($author === "") {
      respond(422, ["error" => "Укажите параметр author"]);
    }
    $stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM books WHERE author = :a");
    $stmt->execute([":a" => $author]);
    respond(200, ["author" => $author, "count" => (int)$stmt->fetch()["cnt"]]);
  }

  respond(404, ["error" => "Неизвестное действие"]);
}


if ($method !== "POST" && $method !== "DELETE") {
  respond(405, ["error" => "Метод не поддерживается"]);
}


if (!isset($_SESSION["user_id"])) {
  respond(401, ["error" => "Требуется вход"]);
}


$stmt = $pdo->prepare("SELECT role FROM users WHERE id = :id");
$stmt->execute([":id" => $_SESSION["user_id"]]);
$role = $stmt->fetch()["role"] ?? null;

if ($role !== "admin") {
  respond(403, ["error" => "Изменять записи может только администратор"]);
}


$sent = $_POST["csrf"] ?? "";
if (!is_string($sent) || !hash_equals($_SESSION["csrf"] ?? "", $sent)) {
  respond(403, ["error" => "Проверка CSRF не пройдена"]);
}



if ($action === "add_book") {
  $title  = is_string($_POST["title"] ?? "") ? trim($_POST["title"]) : "";
  $author = is_string($_POST["author"] ?? "") ? trim($_POST["author"]) : "";
  $year   = (int)($_POST["year"] ?? 0);

  if ($title === "" || $author === "" || $year < 1450 || $year > 2100) {
    respond(422, ["error" => "Название, автор обязательны; год — от 1450 до 2100"]);
  }
  $stmt = $pdo->prepare(
    "INSERT INTO books (title, author, year) VALUES (:t, :a, :y)"
  );
  $stmt->execute([":t" => $title, ":a" => $author, ":y" => $year]);
  respond(201, ["ok" => true, "id" => (int)$pdo->lastInsertId()]);
}

if ($action === "delete_book") {
  $id = (int)($_POST["id"] ?? 0);
  $stmt = $pdo->prepare("DELETE FROM books WHERE id = :id");
  $stmt->execute([":id" => $id]);
  respond(200, ["ok" => true, "deleted" => $id]);
}

if ($action === "set_role") {
  $userId = (int)($_POST["id"] ?? 0);
  $newRole = $_POST["role"] ?? "";
  if (!in_array($newRole, ["user", "admin"], true)) {
    respond(422, ["error" => "Роль: user или admin"]);
  }
  if ($userId === (int)$_SESSION["user_id"]) {
    respond(422, ["error" => "Нельзя менять собственную роль"]);
  }
  $stmt = $pdo->prepare("UPDATE users SET role = :r WHERE id = :id");
  $stmt->execute([":r" => $newRole, ":id" => $userId]);
  respond(200, ["ok" => true, "user" => $userId, "role" => $newRole]);
}

if ($action === "delete_user") {
  $userId = (int)($_POST["id"] ?? 0);
  if ($userId === (int)$_SESSION["user_id"]) {
    respond(422, ["error" => "Нельзя удалить собственную учётную запись"]);
  }
  $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
  $stmt->execute([":id" => $userId]);
  respond(200, ["ok" => true, "deleted" => $userId]);
}

respond(404, ["error" => "Неизвестное действие"]);
