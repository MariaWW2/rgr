<?php

include "config.php";
include "data/info.php";

function ay_page_error(int $code, string $message): void {
  http_response_code($code);
  include "includes/header.php";
  echo '<main class="guide"><h1>Некорректный запрос</h1>'
     . "<p>" . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . "</p>"
     . '<p><a href="catalog.php">Сбросить фильтры</a></p></main>';
  include "includes/footer.php";
  exit;
}


$qParam = $_GET["q"] ?? "";
if (!is_string($qParam)) ay_page_error(400, "Параметр q должен быть строкой.");
$q = trim($qParam);
if (mb_strlen($q, "UTF-8") > 100) ay_page_error(400, "Параметр q длиннее 100 символов.");


$aParam = $_GET["author"] ?? "";
if (!is_string($aParam)) ay_page_error(400, "Параметр author должен быть строкой.");
$author = trim($aParam);
if (mb_strlen($author, "UTF-8") > 100) ay_page_error(400, "Параметр author длиннее 100 символов.");


$dParam = $_GET["d"] ?? "";
if (!is_string($dParam)) ay_page_error(400, "Параметр d должен быть строкой.");
$d = trim($dParam);
if ($d !== "" && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) {
  ay_page_error(400, "Параметр d должен быть датой в формате ГГГГ-ММ-ДД.");
}


$sortParam = isset($_GET["sort"]) && is_string($_GET["sort"]) ? $_GET["sort"] : "new";
$orderMap = [
  "new"   => "created_at DESC, id DESC",
  "old"   => "created_at ASC, id ASC",
  "title" => "title ASC, id ASC",
];
if (!isset($orderMap[$sortParam])) {
  ay_page_error(400, "Неизвестный порядок сортировки.");
}
$orderBy = $orderMap[$sortParam];


$perPage = 3;
$pageParam = $_GET["page"] ?? "1";
if (!is_string($pageParam) || !preg_match('/^\d+$/', $pageParam) || (int)$pageParam < 1) {
  ay_page_error(400, "Параметр page должен быть целым числом от 1.");
}
$page = (int)$pageParam;


$where = [];
$params = [];
if ($q !== "")      { $where[] = "title LIKE :q";        $params[":q"] = "%" . $q . "%"; }
if ($author !== "") { $where[] = "author LIKE :author";  $params[":author"] = "%" . $author . "%"; }
if ($d !== "")      { $where[] = "created_at = :d";      $params[":d"] = $d; }
$whereSql = $where ? " WHERE " . implode(" AND ", $where) : "";


$stmt = $pdo->prepare("SELECT COUNT(*) FROM books" . $whereSql);
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();

$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) {
  $page = $totalPages; 
}
$offset = ($page - 1) * $perPage;

$sql = "SELECT id, title, content, created_at, author FROM books" . $whereSql
     . " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue($key, $value);
}
$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$ay_array = $stmt->fetchAll();


function ay_page_link(int $p): string {
  global $q, $author, $d, $sortParam;
  $args = array_filter(
    ["q" => $q, "author" => $author, "d" => $d, "sort" => $sortParam],
    function ($v) { return $v !== ""; }
  );
  $args["page"] = $p;
  return "catalog.php?" . http_build_query($args);
}

include "includes/header.php";
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Каталог — Новый навык</title>
    <link rel="stylesheet" href="styles.css" />
    <script src="catalog.js" defer></script>
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <?php  ?>
    <main id="main">
      <h1>Курсы</h1>
      <p class="prose">
        Каталог учебных записей: вёрстка, PHP и работа с данными.
      </p>

      <form class="filters" action="catalog.php" method="get">
        <label> Название
          <input name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, "UTF-8"); ?>" />
        </label>
        <label> Автор
          <input name="author" value="<?php echo htmlspecialchars($author, ENT_QUOTES, "UTF-8"); ?>" />
        </label>
        <label> Дата
          <input type="date" name="d" value="<?php echo htmlspecialchars($d, ENT_QUOTES, "UTF-8"); ?>" />
        </label>
        <label> Порядок
          <select name="sort">
            <option value="new"<?php echo $sortParam === "new" ? " selected" : ""; ?>>Сначала новые</option>
            <option value="old"<?php echo $sortParam === "old" ? " selected" : ""; ?>>Сначала старые</option>
            <option value="title"<?php echo $sortParam === "title" ? " selected" : ""; ?>>По названию</option>
          </select>
        </label>
        <button>Найти</button>
      </form>

      <div class="filters">
        <button type="button" id="toggle-desc">Скрыть описания</button>
        <p id="counter" class="meta" role="status"></p>
      </div>

      <?php if ($total === 0) { ?>
      <p class="notice">
        Ничего не найдено. Попробуйте изменить условия
        или <a href="catalog.php">сбросить фильтры</a>.
      </p>
      <?php } else { ?>
      <p class="notice">
        Найдено записей: <?php echo $total; ?>.
        Страница <?php echo $page; ?> из <?php echo $totalPages; ?>.
      </p>
      <?php } ?>

      <div class="grid">
        <?php foreach ($ay_array as $item) { ?>
        <div class="card">
          <span class="tag"><?php echo htmlspecialchars($item["author"], ENT_QUOTES, "UTF-8"); ?></span>
          <h2>
            <a href="detail.php?id=<?php echo (int)$item["id"]; ?>">
              <?php echo htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8"); ?>
            </a>
          </h2>
          <p class="meta">
            <time datetime="<?php echo htmlspecialchars($item["created_at"], ENT_QUOTES, "UTF-8"); ?>">
              <?php echo ay_format_date($item["created_at"]); ?>
            </time>
          </p>
          <p class="card-desc">
            <?php echo htmlspecialchars($item["content"], ENT_QUOTES, "UTF-8"); ?>
          </p>
          <p><a href="detail.php?id=<?php echo (int)$item["id"]; ?>">Подробнее</a></p>
        </div>
        <?php } ?>
      </div>

      <?php if ($total > 0 && $totalPages > 1) { ?>
      <nav class="pagination">
        <?php for ($p = 1; $p <= $totalPages; $p++) { ?>
        <?php if ($p === $page) { ?>
        <strong aria-current="page"><?php echo $p; ?></strong>
        <?php } else { ?>
        <a href="<?php echo ay_page_link($p); ?>"><?php echo $p; ?></a>
        <?php } ?>
        <?php } ?>
      </nav>
      <?php } ?>

      <p class="meta">
        На этой странице записей: <?php echo count($ay_array); ?>.
        Средняя длина заголовка по странице: <?php echo ay_average_title_length($ay_array); ?> символов.
      </p>
      <p class="notice">
        <a href="README.php">Инструкция</a>.
      </p>
    </main>
    <footer>
     
      <p>Web-программирование · Учебный проект, 2026</p>
      <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
    </footer>
  </body>
</html>
