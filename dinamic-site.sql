-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Май 20 2024 г., 20:21
-- Версия сервера: 8.0.31
-- Версия PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `dinamic-site`
--

-- --------------------------------------------------------

--
-- Структура таблицы `comments`
--

CREATE TABLE `comments` (
  `id` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `page` int NOT NULL,
  `email` varchar(110) NOT NULL,
  `comment` text NOT NULL,
  `created_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `comments`
--

INSERT INTO `comments` (`id`, `status`, `page`, `email`, `comment`, `created_date`) VALUES
(2, 1, 27, 'ahdepc88@gmail.com', '<p>. At erat pellentesque adipiscing commodo elit at. Consectetur a erat nam at lectus urna duis convallis. Rhoncus est pellentesque elit ullamcorper dignissim. Non nisi est sit amet facilisis. Tellus orci ac auctor augue mauris augue neque gravida. Ornare aenean euismod elementum nisi quis eleifend quam adipiscing vitae. Mattis enim ut tellus elementum sagittis vitae et. Nec tincidunt praes</p>', '2024-05-11 19:39:46'),
(3, 1, 26, 'ah@gmail.com', 'Dr.Blood - прекрасный сайт!', '2024-05-11 19:39:46'),
(6, 1, 24, 'test22@gmail.com', '<p>Dr.Blood - прекрасный сайт!</p>', '2024-05-11 19:39:46'),
(7, 1, 24, 'test22@gmail.com', 'Dr.Blood - прекрасный сайт!', '2024-05-11 19:39:46'),
(8, 1, 20, 'test22@gmail.com', '<p>Спасибо, очень помогли!</p><p>22222222</p>', '2024-05-11 19:39:46'),
(10, 1, 22, 'ahdepc88@gmail.com', 'Спасибо, очень помогли!', '2024-05-11 19:39:46'),
(11, 1, 20, 'test11@gmail.com', '<p>Спасибо, очень помогли!</p>', '2024-05-11 19:39:46'),
(12, 0, 20, 'test11@gmail.com', 'Спасибо, очень помогли!', '2024-05-11 19:39:46'),
(13, 0, 20, 'test11@gmail.com', 'Dr.Blood - прекрасный сайт!', '2024-05-11 19:39:46'),
(14, 0, 20, 'test11@gmail.com', 'Dr.Blood - прекрасный сайт!', '2024-05-11 19:39:46');

-- --------------------------------------------------------

--
-- Структура таблицы `doc`
--

CREATE TABLE `doc` (
  `id` int NOT NULL,
  `title` varchar(125) NOT NULL,
  `content` text NOT NULL,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `doc`
--

INSERT INTO `doc` (`id`, `title`, `content`, `created`) VALUES
(1, 'Диванный эксперт', '<p>фцв цв цв</p><h1>ЦВ ФЦв Ф Цв</h1><p>&nbsp;</p><p>Цв Цв ФЦв&nbsp;</p><ul><li>фцвфцв</li><li>фцвфцв</li><li>фцвфцв</li></ul><p>фцвфцвфцвфв</p><ol><li>фцвф</li><li>фцвфцв<ol><li>вцв</li><li>фвфыв</li></ol></li><li>фывфыв</li><li>&nbsp;</li></ol>', '2024-05-11 19:39:46'),
(2, 'фыйцйцвйвйв', '<p>фыыйыс</p>', '2024-05-11 19:39:46'),
(3, 'Третья документация', '<h2>Основы третеье йдокументации</h2><p>Это обычный параграфф</p><ul><li>Это просто список</li><li>второй пункт списка<ul><li>подсписок</li><li>подсписок-2</li></ul></li></ul>', '2024-05-11 19:39:46'),
(4, 'AndreiTest', '<p>аукп ука ука укп</p>', '2024-05-11 19:39:46');

-- --------------------------------------------------------

--
-- Структура таблицы `glukoza`
--

CREATE TABLE `glukoza` (
  `id_glu` int NOT NULL,
  `znachenie` float NOT NULL,
  `status` tinyint NOT NULL,
  `data` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `glukoza`
--

INSERT INTO `glukoza` (`id_glu`, `znachenie`, `status`, `data`, `user_id`) VALUES
(11, 6.4, 1, '2024-05-13 12:48:51', 53),
(12, 4.5, 1, '2024-05-13 12:50:07', 53),
(13, 5.6, 1, '2024-05-13 12:51:01', 53),
(14, 5.6, 1, '2024-05-13 12:51:16', 54),
(15, 6.4, 1, '2024-05-13 13:25:29', 54),
(16, 4.5, 1, '2024-05-13 13:28:20', 54),
(17, 5.6, 1, '2024-05-13 17:12:00', 54),
(18, 6.4, 1, '2024-05-15 20:44:29', 55),
(19, 3.2, 1, '2024-05-15 21:03:26', 55),
(20, 4.5, 1, '2024-05-15 21:03:29', 55);

-- --------------------------------------------------------

--
-- Структура таблицы `posts`
--

CREATE TABLE `posts` (
  `id` int NOT NULL,
  `id_user` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `status` tinyint NOT NULL,
  `id_topic` int DEFAULT NULL,
  `created_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `posts`
--

INSERT INTO `posts` (`id`, `id_user`, `title`, `img`, `content`, `status`, `id_topic`, `created_date`) VALUES
(20, 50, 'Медицина', 'image3.jpg', '<p>интересность</p>', 0, 15, '2024-05-11 19:39:46'),
(21, 50, 'Сахарок и его особенности', 'image4.jpg', '<p>Сахар и чем он опасен</p>', 1, 15, '2024-05-11 19:39:46'),
(22, 50, 'Важно знать', '1619360866_test2.jpg', '<p>третья статья</p>', 1, 18, '2024-05-11 19:39:46'),
(23, 50, 'Честно-честно.', '1619360866_test1.jpg', '<p>Мы очень старались.</p>', 1, 15, '2024-05-11 19:39:46'),
(24, 50, 'Полезно помнить', '1619360830_test3.jpg', '<p>Пост 2</p>', 1, 18, '2024-05-11 19:39:46'),
(26, 51, 'Диета', 'image4.jpg', '<p>Категории диет<p>', 1, 17, '2024-05-11 19:39:46'),
(27, 50, 'Диета для маленьких', 'image5.jpg', '<p>Дети не исключение в данной болезни, за ними необходим более усиленный контроль.</p>', 1, 17, '2024-05-11 19:39:46');

-- --------------------------------------------------------

--
-- Структура таблицы `topics`
--

CREATE TABLE `topics` (
  `id` int NOT NULL,
  `name` varchar(121) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `topics`
--

INSERT INTO `topics` (`id`, `name`, `description`) VALUES
(15, 'Здоровье', 'Все о здоровье'),
(16, 'Лечение', 'Все от врачей...'),
(17, 'Диеты', 'Во время болезни бывает необходимо соблюдать диеты.'),
(18, 'Топ статей на данный момент', 'Категория для вывода статей в горизонтальное слайдшоу на главной странице.');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `admin` tinyint NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `admin`, `username`, `email`, `password`, `created`) VALUES
(51, 1, 'test', 'ah@gmail.com', '$2y$10$bsx9bl2pS0sNvBDXLI5ksOyHd8CiXU54FhSNyrevwHksMPB.aistG', '2024-05-11 16:16:41'),
(52, 0, 'Test22', 'test22@gmail.com', '$2y$10$QnMnaL.Uzbi77Y3XaFA1MeofmCh8M31fMCvahekLt0dPBP7twpeq2', '2024-05-11 18:23:26');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `doc`
--
ALTER TABLE `doc`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `glukoza`
--
ALTER TABLE `glukoza`
  ADD PRIMARY KEY (`id_glu`),
  ADD KEY `fk_user_id` (`user_id`);

--
-- Индексы таблицы `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_topic` (`id_topic`);

--
-- Индексы таблицы `topics`
--
ALTER TABLE `topics`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `doc`
--
ALTER TABLE `doc`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `glukoza`
--
ALTER TABLE `glukoza`
  MODIFY `id_glu` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT для таблицы `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT для таблицы `topics`
--
ALTER TABLE `topics`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `glukoza`
--
ALTER TABLE `glukoza`
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`id_topic`) REFERENCES `topics` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
