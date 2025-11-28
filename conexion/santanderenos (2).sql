-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2025 a las 15:23:32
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
-- Base de datos: `santanderenos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito_pedidos`
--

CREATE TABLE `carrito_pedidos` (
  `id_carrito` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `direccion`, `telefono`) VALUES
(9, 'ClientePrueba Perez', 'Calle Falsa 123', '3017894561');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_plato` int(11) DEFAULT NULL,
  `cantidad` int(11) NOT NULL,
  `fecha_pedido` date DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_cliente`, `id_plato`, `cantidad`, `fecha_pedido`, `total`) VALUES
(24, 9, 3, 1, NULL, 1.00),
(25, 9, 3, 1, NULL, 1.00),
(26, 9, 3, 1, NULL, 1.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `platos`
--

CREATE TABLE `platos` (
  `id_plato` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `foto_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `platos`
--

INSERT INTO `platos` (`id_plato`, `nombre`, `precio`, `foto_url`) VALUES
(3, 'arepa', 4000.00, 'IMG/arepas.jpg'),
(6, 'chorizo', 5000.00, 'IMG/chorizo.jpg'),
(7, 'platano asado', 8000.00, 'IMG/platano.jpg'),
(8, 'mute', 10000.00, 'IMG/sopa1.png'),
(9, 'gaseosas', 5000.00, 'IMG/postobon.jpg'),
(10, 'jugos naturales', 5000.00, 'IMG/jugoleche.jpg'),
(11, 'patacon', 5000.00, 'IMG/patacon.jpg'),
(12, 'pechuga', 34000.00, 'IMG/pechuga4k.png'),
(13, 'hamburguesa', 12000.00, 'IMG/hamburguesa.jpg'),
(14, 'pepitoria', 23000.00, 'IMG/pepitoria.jpg'),
(15, 'Helados', 4000.00, 'IMG/helado.jpg'),
(16, 'churrasco', 28000.00, 'IMG/churrasco.jpg'),
(17, 'gelatinas', 3000.00, 'IMG/dulces2.webp'),
(18, 'bandeja paisa', 43000.00, 'IMG/bandeja.jpg'),
(19, 'mute', 12000.00, 'IMG/mute2.jpg'),
(20, 'Sobrebarriga', 28000.00, 'IMG/platos4k.png'),
(21, 'Hot cake', 18000.00, 'IMG/dulces3.jpg'),
(22, 'Dulce de coco', 8000.00, 'IMG/dulces1.webp'),
(23, 'Guarapo', 8000.00, 'IMG/guarapo.jpg'),
(24, 'Limonada de menta', 8000.00, 'IMG/limonada.webp');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `platos_carrito`
--

CREATE TABLE `platos_carrito` (
  `id_carrito` int(11) NOT NULL,
  `id_plato` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id_reserva` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `fecha_reserva` date DEFAULT NULL,
  `hora_reserva` time DEFAULT NULL,
  `numero_personas` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id_reserva`, `id_cliente`, `fecha_reserva`, `hora_reserva`, `numero_personas`) VALUES
(28, 9, '2025-11-12', '06:48:00', 12),
(29, 9, '2025-11-13', '07:05:00', 1),
(30, 9, '2025-11-13', '07:17:00', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_usuario` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contrasena` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `rol` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_usuario`, `email`, `contrasena`, `telefono`, `rol`) VALUES
(9, 'richi', 'richi@gmail.com', '$2y$10$/rp7cSw52mrJVesz83eQ4e/Hq9L1KvjLqJT1OvKygJLi7fRfPHeuG', '1234567891', 'Administrador'),
(10, 'palomino', 'palo@gmail.com', '$2y$10$oTOuA0K4Xoxt116wbkBCle5TEg/G0jTpgqtCq5li3gEQBNt18/ynG', '1234567891', 'Cliente');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito_pedidos`
--
ALTER TABLE `carrito_pedidos`
  ADD PRIMARY KEY (`id_carrito`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_plato` (`id_plato`);

--
-- Indices de la tabla `platos`
--
ALTER TABLE `platos`
  ADD PRIMARY KEY (`id_plato`);

--
-- Indices de la tabla `platos_carrito`
--
ALTER TABLE `platos_carrito`
  ADD PRIMARY KEY (`id_carrito`,`id_plato`),
  ADD KEY `id_plato` (`id_plato`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id_reserva`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carrito_pedidos`
--
ALTER TABLE `carrito_pedidos`
  MODIFY `id_carrito` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `platos`
--
ALTER TABLE `platos`
  MODIFY `id_plato` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito_pedidos`
--
ALTER TABLE `carrito_pedidos`
  ADD CONSTRAINT `carrito_pedidos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`id_plato`) REFERENCES `platos` (`id_plato`);

--
-- Filtros para la tabla `platos_carrito`
--
ALTER TABLE `platos_carrito`
  ADD CONSTRAINT `platos_carrito_ibfk_1` FOREIGN KEY (`id_carrito`) REFERENCES `carrito_pedidos` (`id_carrito`),
  ADD CONSTRAINT `platos_carrito_ibfk_2` FOREIGN KEY (`id_plato`) REFERENCES `platos` (`id_plato`);

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
