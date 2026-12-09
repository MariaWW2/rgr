<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Учиться небольшими шагами</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <?php include "data/info.php"; include "includes/header.php"; ?>
    <main class="guide" id="main">
      <section class="hero">
        <h1>Учиться небольшими шагами</h1>
        <p>Практические курсы с понятной целью каждого занятия.</p>
        <a class="button" href="catalog.php">Открыть каталог</a>
      </section>

      <h2>Последние обновления</h2>
      <div class="grid">
        <?php $latest = array_slice($ay_array, -3); ?>
        <?php foreach ($latest as $item) { ?>
        <article class="card">
          <span class="tag"><?php echo htmlspecialchars($item['author'], ENT_QUOTES, 'UTF-8'); ?></span>
          <h2><a href="detail.php?id=<?php echo (int)$item['id']; ?>"><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></a></h2>
          <p class="meta"><time datetime="<?php echo $item['created_at']; ?>"><?php echo ay_format_date($item['created_at']); ?></time></p>
          <p>
            <?php echo htmlspecialchars($item['content'], ENT_QUOTES, 'UTF-8'); ?>
          </p>
          <a href="detail.php?id=<?php echo (int)$item['id']; ?>">Подробнее</a>
        </article>
        <?php } ?>
      </div>

      <h2>О проекте</h2>
      <p>Новый навык — небольшой учебный сайт. Все имена и записи вымышлены.</p>
      <p class="notice">
        Учебный HTML-макет. Поиск, сохранение, вход и изменение записей появятся после
        интеграции PHP. <a href="README.php">Инструкция</a>.
      </p>
    </main>
  </body>
</html>
