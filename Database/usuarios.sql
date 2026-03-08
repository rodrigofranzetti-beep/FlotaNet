-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 03-03-2026 a las 12:29:30
-- Versión del servidor: 11.4.10-MariaDB
-- Versión de PHP: 8.4.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `nomajfun_noticias`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `rol` enum('admin','conductor') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`) VALUES
(1, 'Matías Maurici', 'mmaurici@amdc.org.ar', '$2y$10$/blwGKDDT.4c2JeaJ7oeJ.uP82OuuA9pRX0eqml4N.30poHUZfwrW', 'admin'),
(2, 'Mauro Aimar', 'maimar@centroasistencial.com.ar', '$2y$10$2kqZEfmUMlQWWZI0i5w2au0RUnRejH/w5FKXFyoShjqM6g4bBA1mi', 'admin'),
(3, 'Santiago Burgui', 'sburgi@centroasistencial.com.ar', '$2y$10$1jMXykW5A3UASQVDc0ipgObL0eeZJRgwtmOGO2HkzLLg5/Fnxo3qm', 'conductor'),
(4, 'Bruno Ferrero', 'bferrero@centroasistencial.com.ar', '$2y$10$LX/31GmQKP18k.QTTkpq/OgSwuj4BPgBlI6CMzJTYxA3JQ3zEKT7K', 'admin'),
(5, 'Cecilia Beltramo', 'cbeltramo@centroasistencial.com.ar', '$2y$10$MBpvKikHpqkZ5uDaSUI3he/QL5fFimct4Tk8b8YuhQpq/boRdNjZC', 'admin'),
(8, 'Leandro Ganem', 'lganem@centroasistencial.com.ar', '$2y$10$ULxnnwzMYgb5wnbaDuH98e02eKGQPGv.is8eqaX9duECuPxxuj0Zq', 'conductor'),
(9, 'Melina Gaggi', 'magaggi@centroasistencial.com.ar', '$2y$10$OSw1/uqke87X0x7P18QkM.k38QWBWzyoAsfYwWxnQ9VPI7a5N8xxq', 'conductor'),
(10, 'Matías Mina', 'mmina@centroasistencial.com.ar', '$2y$10$ARamFBlfRIhUrPwzkn8BhuUt.9rZOb0TZZqbZ.MMPZlY53tq6rOhC', 'admin'),
(11, 'Virginia Barberis', 'vbarberis@centroasistencial.com.ar', '$2y$10$vFufakn3Eiop0j83E6ydi.Vmc4KD/qnLCkUFVWThut2POjeYqXXQO', 'conductor');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
