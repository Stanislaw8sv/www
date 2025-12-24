-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 22 2025 г., 00:33
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `compmarket`
--

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(140) NOT NULL,
  `phone` varchar(60) NOT NULL,
  `address` varchar(260) NOT NULL,
  `payment_method` enum('card','cash') NOT NULL,
  `total_rub` int(11) NOT NULL DEFAULT 0,
  `status` enum('new','processing','shipped','done','canceled') NOT NULL DEFAULT 'new',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `phone`, `address`, `payment_method`, `total_rub`, `status`, `created_at`) VALUES
(1, 3, 'Stanislaw', '+7 920-998-02-90', '12 Park Lane', 'card', 10991, 'canceled', '2025-12-21 03:30:55'),
(2, 3, 'Stanislaw', '+7 920-998-02-90', '12 Park Lane', 'cash', 120000, 'new', '2025-12-21 22:17:45');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `price_rub` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `price_rub`, `qty`) VALUES
(1, 1, 1, 10991, 1),
(2, 2, 13, 20000, 6);

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(220) NOT NULL,
  `category` varchar(80) NOT NULL,
  `price_rub` int(11) NOT NULL DEFAULT 0,
  `stock_qty` int(11) NOT NULL DEFAULT 0,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price_rub`, `stock_qty`, `description`, `image`, `is_active`, `created_at`) VALUES
(1, 'Процессор Ryzen 5 5600 2.4GHz', 'Процессоры', 10991, 18, '6 ядер / 12 потоков.', '594b674360b372fe8e.jpg', 1, '2025-12-21 03:19:23'),
(2, 'Процессор Intel Core i5‑12400F 2.4GHz', 'Процессоры', 12990, 9, '6 ядер / 12 потоков.', '17813e3512221cea3c.jpg', 1, '2025-12-21 03:19:23'),
(3, 'Видеокарта GeForce RTX 4060 8GB', 'Видеокарты', 34990, 6, 'Современная видеокарта для Full HD. Поддержка DLSS.', 'ef9ab940de29856d07.jpg', 1, '2025-12-21 03:19:23'),
(4, 'Видеокарта Radeon RX 7600 8GB', 'Видеокарты', 32990, 5, 'Комфортная игра в Full HD. Энергоэффективность и тихие кулеры.', '6dab39aa5beb477ce8.jpg', 1, '2025-12-21 03:19:23'),
(5, 'Материнская плата B550 ATX', 'Материнские платы', 11990, 8, 'Поддержка Ryzen 3000/5000, M.2 NVMe, хороший VRM.', '4fac81dbf899a9c525.jpg', 1, '2025-12-21 03:19:23'),
(6, 'Материнская плата B760 mATX', 'Материнские платы', 12990, 7, 'Под LGA1700, PCIe 4.0, два M.2, компактный формат.', '491390daa7c6cc78de.jpg', 1, '2025-12-21 03:19:23'),
(7, 'ОЗУ DDR4 16GB (2×8) 3200', 'Оперативная память', 4990, 20, 'Двухканальный комплект. Оптимально для большинства сборок.', '68c58c7432fcfed7d4.jpg', 1, '2025-12-21 03:19:23'),
(8, 'ОЗУ DDR5 32GB (2×16) 5600', 'Оперативная память', 10990, 10, 'Современный комплект памяти для новых платформ.', '48f758e4982ca073b9.jpg', 1, '2025-12-21 03:19:23'),
(9, 'SSD NVMe 1TB PCIe 3.0', 'SSD', 5990, 15, 'Высокие скорости чтения/записи, отличный вариант под систему и игры.', 'de7e59f1c7bfa0a5dc.jpg', 1, '2025-12-21 03:19:23'),
(10, 'SSD SATA 2.5\" 1TB', 'SSD', 4690, 18, 'Надёжный накопитель для апгрейда ноутбука или ПК.', '626c26ab4520e0a84e.jpg', 1, '2025-12-21 03:19:23'),
(11, 'Блок питания 650W 80+ Bronze', 'Блоки питания', 5590, 11, 'Надёжный БП для игровых конфигураций среднего класса.', '3115ad2cf7b1283fe1.jpg', 1, '2025-12-21 03:19:23'),
(12, 'Корпус Mid‑Tower с двумя вентиляторами', 'Корпуса', 4490, 9, 'Продуваемый корпус, стеклянная боковая панель.', '69689af01c3d03035d.jpg', 1, '2025-12-21 03:19:23'),
(13, '123123', 'Процессоры', 20000, 29994, 'фывафывафывафывафывафыва', 'd4333b2a8ec96b4bd1.jpg', 0, '2025-12-21 22:14:41');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `text` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `text`, `status`, `created_at`) VALUES
(1, 1, 2, 5, 'Поставил в систему — всё стабильно, температуры нормальные.', 'approved', '2025-12-21 03:19:23'),
(2, 3, 2, 4, 'В Full HD отлично, шум умеренный.', 'approved', '2025-12-21 03:19:23'),
(3, 9, 2, 5, 'Быстро ставится, система стала заметно бодрее.', 'approved', '2025-12-21 03:19:23'),
(4, 12, 2, 4, 'Сборка удобная, места достаточно.', 'rejected', '2025-12-21 03:19:23'),
(5, 1, 3, 5, 'ужасный процессор', 'rejected', '2025-12-21 03:31:31'),
(7, 1, 4, 2, '123123123123', 'approved', '2025-12-21 23:39:21'),
(8, 2, 3, 1, '1231фаывафывафыва', 'pending', '2025-12-22 02:00:36');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Администратор', 'admin@local.test', '$2b$10$GRreUwburPl.gRIOemmod.tobodMSERZUdzcCdadWetdlbyeAxPGi', 'admin', '2025-12-21 03:19:23'),
(2, 'Покупатель', 'user@local.test', '$2b$10$vuu3froiB3rIhHQYPazsc.qq6KVAqpYHmdSlgg5xjIrsfey9bJZ3.', 'user', '2025-12-21 03:19:23'),
(3, 'Stanislaw', 'xboxonelove@yandex.ru', '$2y$10$0aHQ8ECIIb.HroW.wSoKpuD4pwu6v2M8IIv9sUk6XGEtgr90mCvT.', 'admin', '2025-12-21 03:24:22'),
(4, '123123', 'adm@example.com', '$2y$10$vtKLBKg6FfiHT/PF5qVple8B6iIOJ/lYwYuZFtbIXDGuWG6BmRzC.', 'admin', '2025-12-21 23:37:32');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status` (`status`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `fk_items_product` (`product_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category` (`category`),
  ADD KEY `is_active` (`is_active`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `status` (`status`),
  ADD KEY `fk_reviews_user` (`user_id`);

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
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Ограничения внешнего ключа таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
