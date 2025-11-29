-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-11-2025 a las 21:53:17
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `klparts_site`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` enum('open','checked_out') NOT NULL DEFAULT 'open',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'open', '2025-10-25 15:45:38', '2025-10-25 16:00:56'),
(2, 2, 'open', '2025-10-25 17:12:30', '2025-10-25 17:17:50'),
(3, 2, 'open', '2025-10-25 17:45:57', '2025-10-25 17:49:56'),
(4, 2, 'open', '2025-10-25 21:25:49', '2025-10-25 21:25:49'),
(5, 2, 'open', '2025-11-14 19:15:09', '2025-11-15 02:36:34'),
(6, 2, 'open', '2025-11-15 10:57:51', '2025-11-15 12:21:04'),
(7, 2, 'open', '2025-11-16 00:16:56', '2025-11-16 00:16:56'),
(8, 2, 'open', '2025-11-16 09:27:23', '2025-11-16 09:29:24'),
(9, 2, 'open', '2025-11-16 09:31:36', '2025-11-16 09:31:36'),
(10, 2, 'open', '2025-11-16 09:33:34', '2025-11-16 09:33:34'),
(11, 2, 'open', '2025-11-16 09:34:00', '2025-11-16 09:34:00'),
(12, 2, 'open', '2025-11-16 09:34:31', '2025-11-16 09:35:28'),
(13, 2, 'open', '2025-11-16 09:56:08', '2025-11-16 09:56:08'),
(14, 2, 'open', '2025-11-16 10:02:08', '2025-11-16 10:02:10'),
(15, 2, 'open', '2025-11-16 10:22:01', '2025-11-16 10:22:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `qty`) VALUES
(6, 2, 3, 1),
(9, 3, 3, 3),
(44, 8, 8, 1),
(45, 9, 8, 1),
(46, 10, 8, 1),
(47, 11, 8, 1),
(50, 12, 8, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `slug` varchar(80) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Pernos', 'pernos'),
(2, 'Fajas', 'fajas'),
(3, 'Luces', 'luces'),
(4, 'Accesorios', 'accesorios'),
(5, 'Aceites', 'aceites');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_code` varchar(40) NOT NULL,
  `customer_name` varchar(160) NOT NULL,
  `customer_email` varchar(160) NOT NULL,
  `customer_phone` varchar(32) DEFAULT NULL,
  `customer_doc` varchar(20) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `payment_method` varchar(40) DEFAULT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `total` decimal(10,2) NOT NULL,
  `discount_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_code3` char(3) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_code`, `customer_name`, `customer_email`, `customer_phone`, `customer_doc`, `shipping_address`, `payment_method`, `status`, `total`, `discount_total`, `payment_code3`, `created_at`) VALUES
(10, 2, 'KLP251115-4520', 'ricardo', 'ricardo@hotmail.com', '', '', 'RETIRO EN TIENDA', 'Yape/Plin', 'awaiting_verification', 106.90, 0.00, '632', '2025-11-14 21:24:48'),
(11, 2, 'KLP251115-4087', 'ricardo', 'ricardo@hotmail.com', '', '', 'RETIRO EN TIENDA', 'Yape/Plin', 'awaiting_verification', 94.00, 0.00, '634', '2025-11-14 21:30:15'),
(12, 2, 'KLP251115-1278', 'ricardo', 'ricardo@hotmail.com', '987675654', '78934675', 'Av. Tupac Amaru 3887 Carabayllo, Lima', 'Yape/Plin', 'awaiting_verification', 213.00, 0.00, '564', '2025-11-15 00:52:57'),
(13, 2, 'KLP251115-8624', 'ricardo', 'ricardo@hotmail.com', '987678654', '78676532', 'av. tuapc amaru', 'Yape/Plin', 'awaiting_verification', 104.00, 0.00, '872', '2025-11-15 00:55:23'),
(14, 2, 'KLP251115-7662', 'ricardo', 'ricardo@hotmail.com', '987654321', '78934675', 'Av. Tupac Amaru 3887 Carabayllo, Lima', 'Yape/Plin', 'paid', 99.00, 0.00, '241', '2025-11-15 02:14:59'),
(15, 2, 'KLP251115-8591', 'ricardo', 'ricardo@hotmail.com', '', '', 'RETIRO EN TIENDA', 'Tarjeta', 'pending', 20.61, 2.29, NULL, '2025-11-15 02:24:59'),
(16, 2, 'KLP251115-5422', 'ricardo', 'ricardo@hotmail.com', '', '', 'RETIRO EN TIENDA', 'Yape/Plin', 'ready_for_pickup', 35.00, 0.00, '412', '2025-11-15 02:36:55'),
(17, 2, 'KLP251115-9657', 'ricardo', 'ricardo@hotmail.com', '934074952', '78934675', 'Av. Tupac Amaru 3887 Carabayllo, Lima', 'Yape/Plin', 'awaiting_verification', 191.00, 0.00, '542', '2025-11-15 12:21:18'),
(18, 2, 'KLP251116-6854', 'ricardo', 'ricardo@hotmail.com', '934074952', '78934675', 'Av. Tupac Amaru 3887 Carabayllo, Lima', 'Yape/Plin', 'awaiting_verification', 80.00, 0.00, '422', '2025-11-16 00:17:31'),
(19, 2, 'KLP251116-8954', 'ricardo', 'ricardo@hotmail.com', '934074952', '78934675', 'Av. Tupac Amaru 3887 Carabayllo, Lima', 'Yape/Plin', 'awaiting_verification', 139.00, 0.00, '542', '2025-11-16 09:34:42'),
(20, 2, 'KLP251116-6137', 'ricardo', 'ricardo@hotmail.com', '934074952', '78934675', 'Av. Tupac Amaru 3887 Carabayllo, Lima', 'Yape/Plin', 'awaiting_verification', 80.00, 0.00, '352', '2025-11-16 09:56:52'),
(21, 2, 'KLP251116-2356', 'ricardo', 'ricardo@hotmail.com', '934074952', '78934675', 'Av. Tupac Amaru 3887 Carabayllo, Lima', 'Yape/Plin', 'awaiting_verification', 112.00, 0.00, '642', '2025-11-16 10:02:41'),
(22, 2, 'KLP251116-4484', 'ricardo', 'ricardo@hotmail.com', '934074952', '78934675', 'Av. Tupac Amaru 3887 Carabayllo, Lima', 'Yape/Plin', 'awaiting_verification', 112.00, 0.00, '421', '2025-11-16 10:22:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `sku` varchar(40) NOT NULL,
  `name` varchar(180) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `sku`, `name`, `price`, `quantity`) VALUES
(11, 10, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 2),
(12, 10, 2, 'FAJA-A1', 'Faja A1', 12.90, 1),
(13, 10, 3, 'LUZ-LED12', 'Luz LED 12V', 8.00, 3),
(14, 11, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 2),
(15, 11, 3, 'LUZ-LED12', 'Luz LED 12V', 8.00, 3),
(16, 12, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 1),
(17, 12, 6, 'ACEITE', 'Mobil 4L 10W-40', 89.00, 2),
(18, 13, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 2),
(19, 13, 3, 'LUZ-LED12', 'Luz LED 12V', 8.00, 3),
(20, 14, 6, 'ACEITE', 'Mobil 4L 10W-40', 89.00, 1),
(21, 15, 2, 'FAJA-A1', 'Faja A1', 12.90, 1),
(22, 15, 1, 'PERNO-10', 'Perno M10 x 30', 2.50, 4),
(23, 16, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 1),
(24, 17, 6, 'ACEITE', 'Mobil 4L 10W-40', 89.00, 1),
(25, 17, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 2),
(26, 17, 3, 'LUZ-LED12', 'Luz LED 12V', 8.00, 4),
(27, 18, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 2),
(28, 19, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 3),
(29, 19, 3, 'LUZ-LED12', 'Luz LED 12V', 8.00, 3),
(30, 20, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 2),
(31, 21, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 2),
(32, 21, 3, 'LUZ-LED12', 'Luz LED 12V', 8.00, 4),
(33, 22, 8, 'ACEITE.', 'Repsol 10W-40 1L', 35.00, 2),
(34, 22, 3, 'LUZ-LED12', 'Luz LED 12V', 8.00, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `order_returns`
--

CREATE TABLE `order_returns` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `requested_at` datetime NOT NULL DEFAULT current_timestamp(),
  `resolved_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `sku` varchar(40) NOT NULL,
  `name` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `brand` varchar(80) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `category_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `sales_count` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`id`, `sku`, `name`, `description`, `brand`, `price`, `stock`, `category_id`, `image_url`, `sales_count`, `created_at`) VALUES
(1, 'PERNO-10', 'Perno M10 x 30', 'Perno de acero templado para aplicaciones generales.', 'KLP', 2.50, 5, 1, 'uploads/perno.jpeg', 4, '2025-10-25 15:01:58'),
(2, 'FAJA-A1', 'Faja A1', 'Correa tipo A1 de alta duración.', 'Gates', 12.90, 57, 2, 'uploads/faja a1.png', 3, '2025-10-25 15:01:58'),
(3, 'LUZ-LED12', 'Luz LED 12V', 'Luz LED universal 12V.', 'Philips', 8.00, 53, 3, 'uploads/luz led.jpg', 27, '2025-10-25 15:01:58'),
(4, 'ACE-ESPEJO', 'Espejo retrovisor', 'Accesorio universal compatible con varios modelos.', 'Genérico', 35.00, 14, 4, 'uploads/espejo retro.png', 6, '2025-10-25 15:01:58'),
(6, 'ACEITE', 'Mobil 4L 10W-40', NULL, 'MOBIL', 89.00, 13, 5, 'uploads/p_1763172320_7256.jpg', 4, '2025-11-14 21:05:20'),
(8, 'ACEITE.', 'Repsol 10W-40 1L', NULL, 'Repsol', 35.00, 0, 5, 'uploads/p_1763172405_4330.jpg', 21, '2025-11-14 21:06:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `promotions`
--

CREATE TABLE `promotions` (
  `id` int(11) NOT NULL,
  `name` varchar(160) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `promotions`
--

INSERT INTO `promotions` (`id`, `name`, `description`, `image_url`, `discount_percent`, `is_active`, `created_at`) VALUES
(1, 'Combo Faja + Perno', 'Faja A1 (x1) + Perno M10 (x4)', 'uploads/promo1.png', 10.00, 1, '2025-10-25 15:01:58'),
(2, 'Pack 3 Luces LED', 'Luz LED 12V (x3)', '', 5.00, 0, '2025-10-25 15:01:58'),
(3, 'Accesorios taller', 'Espejo universal (x1) + Perno M10 (x2)', '', 8.00, 0, '2025-10-25 15:01:58'),
(4, 'Pack Luces LED', 'Pack (x2) Luces LED', 'uploads/promo_1763220819_7294.jpg', 10.00, 1, '2025-11-15 10:33:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `promotion_items`
--

CREATE TABLE `promotion_items` (
  `id` int(11) NOT NULL,
  `promotion_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `promotion_items`
--

INSERT INTO `promotion_items` (`id`, `promotion_id`, `product_id`, `qty`) VALUES
(1, 1, 2, 1),
(2, 1, 1, 4),
(3, 2, 3, 3),
(4, 3, 4, 1),
(5, 3, 1, 2),
(6, 4, 3, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stock_alerts`
--

CREATE TABLE `stock_alerts` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `stock_alerts`
--

INSERT INTO `stock_alerts` (`id`, `product_id`, `is_read`, `created_at`) VALUES
(2, 1, 0, '2025-10-25 21:33:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `phone` varchar(32) DEFAULT NULL,
  `document` varchar(20) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `phone`, `document`, `shipping_address`, `created_at`) VALUES
(1, 'Admin', 'admin@hotmail.com', '$2y$10$ZcGpuyzWwetwseQ.XKuFYuy85EjYJYbRYsHUkhqYJtPlShJ7gxwl6', 'admin', '934074952', NULL, NULL, '2025-10-25 15:46:55'),
(2, 'ricardo', 'ricardo@hotmail.com', '$2y$10$CNAJZP4QnK6ZbFdlLWpg8OWjW1Irf8ey89AAnNMcbK4fzoGPbO7GC', 'customer', '934074952', '78934675', 'Av. Tupac Amaru 3887 Carabayllo, Lima', '2025-10-25 15:45:35'),
(4, 'AD Paolo', 'ad@hotmail.com', '$2y$10$..8w.bvEt/eTsPa2F1ck8etS81kMnbIcofZPHXjrpgpcGuL8x8fsy', 'admin', '934074952', NULL, NULL, '2025-11-14 19:18:21');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indices de la tabla `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indices de la tabla `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `order_returns`
--
ALTER TABLE `order_returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`);

--
-- Indices de la tabla `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `promotion_items`
--
ALTER TABLE `promotion_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promotion_id` (`promotion_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `stock_alerts`
--
ALTER TABLE `stock_alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT de la tabla `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `order_returns`
--
ALTER TABLE `order_returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `promotion_items`
--
ALTER TABLE `promotion_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `stock_alerts`
--
ALTER TABLE `stock_alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Filtros para la tabla `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Filtros para la tabla `order_returns`
--
ALTER TABLE `order_returns`
  ADD CONSTRAINT `order_returns_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_returns_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `promotion_items`
--
ALTER TABLE `promotion_items`
  ADD CONSTRAINT `promotion_items_ibfk_1` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `promotion_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Filtros para la tabla `stock_alerts`
--
ALTER TABLE `stock_alerts`
  ADD CONSTRAINT `stock_alerts_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
