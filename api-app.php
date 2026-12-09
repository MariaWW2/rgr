<?php

include "includes/header.php";
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Курсы без перезагрузки</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <a class="skip" href="#main">К содержимому</a>
    <?php  ?>
    <main class="guide" id="main">
      <h1>Курсы без перезагрузки</h1>
      <p>Интерфейс для ЛР 7: данные приходят из api-books.php через fetch.</p>
      <p id="api-status" role="status" aria-live="polite">Загрузка…</p>

      <h2>Добавить запись</h2>
      <form class="form" id="api-form">
        <label> Название <input name="title" required minlength="3" maxlength="120" /></label>
        <label> Описание <textarea name="content" required minlength="20" maxlength="3000"></textarea></label>
        <label> Автор <input name="author" required minlength="2" maxlength="80" /></label>
        <button id="api-add">Добавить</button>
      </form>
      <p id="api-form-msg" class="meta" role="status"></p>

      <h2>Список</h2>
      <div id="api-list" class="grid"></div>

      <p class="notice">
        Данные читаются из базы без перезагрузки страницы. <a href="README.php">Инструкция</a>.
      </p>
    </main>
    <footer>
      
      <p>Web-программирование · Учебный проект, 2026</p>
      <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
    </footer>

    <script>
    (function () {
      const listEl = document.getElementById("api-list");
      const statusEl = document.getElementById("api-status");
      const form = document.getElementById("api-form");
      const formMsg = document.getElementById("api-form-msg");

      function showStatus(text) {
        statusEl.textContent = text;
        statusEl.hidden = false;
      }
      function hideStatus() { statusEl.hidden = true; }

      async function loadBooks() {
        listEl.replaceChildren();
        showStatus("Загрузка…");
        try {
          const res = await fetch("api-books.php");
          if (!res.ok) throw new Error("Сервер ответил " + res.status);
          const data = await res.json();
          if (!data.ok) throw new Error(data.error || "Ответ API без ok");
          if (data.total === 0) {
            showStatus("Записей пока нет — добавьте первую через форму выше.");
            return;
          }
          hideStatus();
          data.items.forEach(function (item) {
            const card = document.createElement("div");
            card.className = "card";
            const h = document.createElement("h2");
            h.textContent = item.title;
            const meta = document.createElement("p");
            meta.className = "meta";
            meta.textContent = item.author + " · " + item.created_at;
            const p = document.createElement("p");
            p.textContent = item.content;
            const del = document.createElement("button");
            del.type = "button";
            del.textContent = "Удалить";
            del.addEventListener("click", function () { removeBook(item.id, item.title); });
            card.append(h, meta, p, del);
            listEl.append(card);
          });
        } catch (err) {
          showStatus("Ошибка загрузки: " + err.message + ". Проверьте сервер и повторите.");
        }
      }

      form.addEventListener("submit", async function (event) {
        event.preventDefault();
        formMsg.textContent = "";
        const title = form.title.value.trim();
        const content = form.content.value.trim();
        const author = form.author.value.trim();
        if (!title || !content || !author) {
          formMsg.textContent = "Заполните все три поля.";
          return;
        }
        const btn = document.getElementById("api-add");
        btn.disabled = true;
        try {
          const res = await fetch("api-books.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ action: "create", title: title, content: content, author: author }),
          });
          const data = await res.json().catch(function () { return null; });
          if (!res.ok || !data || !data.ok) {
            if (data && data.errors) {
              formMsg.textContent = Object.values(data.errors).join(" ");
            } else {
              formMsg.textContent = "Не удалось сохранить запись (сервер ответил: " + res.status + ").";
            }
            return;
          }
          formMsg.textContent = "Запись №" + data.id + " добавлена.";
          form.reset();
          loadBooks();
        } catch (err) {
          formMsg.textContent = "Ошибка сети: " + err.message;
        } finally {
          btn.disabled = false;
        }
      });

      async function removeBook(id, title) {
        if (!confirm("Удалить запись «" + title + "»?")) return;
        try {
          const res = await fetch("api-books.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ action: "delete", id: id }),
          });
          const data = await res.json().catch(function () { return null; });
          if (!res.ok || !data || !data.ok) {
            showStatus("Удалить не удалось: " + ((data && data.error) || "сервер ответил " + res.status));
            return;
          }
          loadBooks();
        } catch (err) {
          showStatus("Ошибка сети при удалении: " + err.message);
        }
      }

      loadBooks();
    })();
    </script>
  </body>
</html>
