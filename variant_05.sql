-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Ноя 10 2026 г., 22:02
-- Версия сервера: 5.7.29-log
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `variant_05`
--

-- --------------------------------------------------------

--
-- Структура таблицы `books`
--

CREATE TABLE `books` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` date NOT NULL,
  `author` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` smallint(5) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `books`
--

INSERT INTO `books` (`id`, `title`, `content`, `created_at`, `author`, `year`) VALUES
(1, 'Записки начинающего верстальщика', 'Путь от первой страницы до учебного сайта: как планировать работу, не бояться консоли и доводить вёрстку до конца.', '2026-10-14', 'Мария Ковалёва', 2026),
(2, 'Селекторы без страха', 'Короткое практическое пособие по CSS: каскад, специфичность и почему один селектор вдруг побеждает другой.', '2026-10-13', 'Игорь Савельев', 2026),
(3, 'PHP: первые шаги', 'Переменные, типы и частые ошибки новичков. После каждой главы — маленькое упражнение для закрепления материала.', '2026-10-11', 'Ольга Нечаева', 2026),
(4, 'Знакомство с MySQL', 'Как устроены таблицы, зачем нужен PDO и почему подготовленные запросы спасают от половины проблем с базой.', '2026-10-12', 'Артём Гусев', 2026),
(5, 'JavaScript в браузере', 'События мыши, обработчики и работа со страницей без перезагрузки. Всё на живом примере одного учебного макета.', '2026-10-10', 'Дина Файзуллина', 2026),
(6, 'От макета к проекту', 'Как собрать разрозненные страницы в цельный сайт: общая шапка, подвал и единые стили в одном файле.', '2026-10-09', 'Валентин Петрович Комиссаров-Гринберг', 2026),
(7, 'Вёрстка \"с нуля\": разбор ошибок', 'Съехавшие отступы, забытые сбросы стилей и перепутанные сетки — каждый случай с картинкой и исправлением.', '2026-10-08', 'Полина Ерохина', 2026),
(8, 'Консоль браузера под рукой', 'Инструменты разработчика как главный помощник: смотрим стили, ловим ошибки и проверяем адаптивность на месте.', '2026-10-07', 'Руслан Хабиров', 2026),
(9, 'Массивы, циклы и списки', 'Храним данные в массиве и выводим циклом. Показываем на примере, почему копировать разметку руками — плохая привычка.', '2026-10-06', 'Ли Ян', 2026),
(10, 'Экранирование и опасные вставки', 'Проверяем, как страница показывает буквальный текст с тегами: <b>жирный текст</b> и <script>alert(\"Привет!\")</script>. После интеграции PHP это должно отображаться как обычный текст, а не выполняться.', '2026-10-05', 'Анвар Галиев', 2026),
(11, 'SQL: выборка по условию', 'Составляем фильтр WHERE и сортировку ORDER BY. Разбираем, почему запрос \"на глазок\" возвращает лишние строки.', '2026-10-12', 'Камила Юсупова', 2026),
(12, 'Отчёты и таблицы', 'Готовим данные к выводу таблицей: заголовки, порядок колонок и пустые значения. Что показать на печать, а что скрыть.', '2026-10-03', 'Наталья Зорина', 2026),
(14, 'заметки Анны', 'Короткая проверочная запись для фильтра по автору', '2026-11-10', 'Анна Миронова', 2026);

-- --------------------------------------------------------

--
-- Структура таблицы `contacts`
--

CREATE TABLE `contacts` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`) VALUES
(1, 'Учебная администрация', 'info@novyi-navyk.local', '+7 (347) 200-00-00'),
(2, 'Поддержка студентов', 'help@novyi-navyk.local', '+7 (347) 200-00-01');

-- --------------------------------------------------------

--
-- Структура таблицы `saved_books`
--

CREATE TABLE `saved_books` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `book_id` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `saved_books`
--

INSERT INTO `saved_books` (`id`, `user_id`, `book_id`, `created_at`) VALUES
(2, 1, 3, '2026-11-10 17:15:09'),
(3, 1, 1, '2026-11-10 17:15:19');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Иван Петров', 'ivan@example.com', '$2y$10$mzw51asDfp36p4R02fLGTeCi83N6STs5Z6i9Tc789W.2CFPwUMOaO', 'user', '2026-11-09 19:00:00'),
(2, 'Админ', 'admin@example.com', '$2y$10$OxdZKmVHqfOHRwNKxf9cpeov/hof3lx0YvJ8VwuRWOBdP0j0djb5u', 'admin', '2026-11-10 12:38:56');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_author` (`author`);

--
-- Индексы таблицы `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `saved_books`
--
ALTER TABLE `saved_books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_book` (`user_id`,`book_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `books`
--
ALTER TABLE `books`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `saved_books`
--
ALTER TABLE `saved_books`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `saved_books`
--
ALTER TABLE `saved_books`
  ADD CONSTRAINT `saved_books_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `saved_books_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
