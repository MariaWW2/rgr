<?php

include "config.php";

header("Content-Type: application/json; charset=utf-8");

function ay_api(array $data, int $code = 200): void {
  http_response_code($code);
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

$method = $_SERVER["REQUEST_METHOD"];


if ($method === "GET") {
  $items = $pdo->query(
    "SELECT id, title, content, created_at, author FROM books ORDER BY id"
  )->fetchAll();
  ay_api(["ok" => true, "total" => count($items), "items" => $items]);
}


if ($method === "POST") {
  $body = json_decode((string)file_get_contents("php://input"), true);
  if (!is_array($body)) {
    ay_api(["ok" => false, "error" => "Тело запроса должно быть корректным JSON"], 400);
  }

  $action = is_string($body["action"] ?? "") ? $body["action"] : "";

  if ($action === "create") {
    $title   = is_string($body["title"] ?? "")   ? trim($body["title"])   : "";
    $content = is_string($body["content"] ?? "") ? trim($body["content"]) : "";
    $author  = is_string($body["author"] ?? "")  ? trim($body["author"])  : "";

    
    $errors = [];
    if (mb_strlen($title, "UTF-8") < 3 || mb_strlen($title, "UTF-8") > 120) {
      $errors["title"] = "Название: от 3 до 120 символов.";
    }
    if (mb_strlen($content, "UTF-8") < 20 || mb_strlen($content, "UTF-8") > 3000) {
      $errors["content"] = "Описание: от 20 до 3000 символов.";
    }
    if (mb_strlen($author, "UTF-8") < 2 || mb_strlen($author, "UTF-8") > 80) {
      $errors["author"] = "Автор: от 2 до 80 символов.";
    }
    if ($errors) {
      ay_api(["ok" => false, "errors" => $errors], 400);
    }

    $stmt = $pdo->prepare(
      "INSERT INTO books (title, content, created_at, author)
       VALUES (:title, :content, CURDATE(), :author)"
    );
    $stmt->execute([":title" => $title, ":content" => $content, ":author" => $author]);
    ay_api(["ok" => true, "id" => (int)$pdo->lastInsertId()], 201);
  }

  if ($action === "delete") {
    $raw = $body["id"] ?? null;
    $id  = is_int($raw) ? $raw
        : (is_string($raw) && ctype_digit($raw) ? (int)$raw : 0);

   
    $stmt = $pdo->prepare("SELECT id FROM books WHERE id = :id");
    $stmt->execute([":id" => $id]);
    if (!$stmt->fetch()) {
      ay_api(["ok" => false, "error" => "Запись №" . (int)$id . " не найдена"], 404);
    }
    $stmt = $pdo->prepare("DELETE FROM books WHERE id = :id");
    $stmt->execute([":id" => $id]);
    ay_api(["ok" => true]);
  }

  ay_api(["ok" => false, "error" => "Неизвестное действие"], 400);
}

ay_api(["ok" => false, "error" => "Метод не поддерживается"], 405);
