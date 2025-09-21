-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-07-2025 a las 23:25:48
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `vap`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docentes`
--

CREATE TABLE `docentes` (
  `id_docente` int(11) NOT NULL,
  `cod_ins` varchar(20) DEFAULT NULL,
  `apellido` varchar(50) DEFAULT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `dni` varchar(15) DEFAULT NULL,
  `punt_total` decimal(6,3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `docentes`
--

INSERT INTO `docentes` (`id_docente`, `cod_ins`, `apellido`, `nombre`, `dni`, `punt_total`) VALUES
(12, 'I20250620001', 'Balmaceda', 'Emmanuel Eduardo', '33059379', '0.000'),
(13, 'I20250623002', 'silva', 'jeremias', '32214371', '0.000'),
(16, 'I20250627004', 'Palta ', 'Roberto ', '47285718', '0.000'),
(17, 'I20250627005', 'Palta ', 'Roberto ', '28456789', '0.000'),
(18, 'I20250627006', 'Palta ', 'Roberto ', '28456789', '0.000'),
(19, 'I20250627007', 'Palta ', 'Roberto ', '28456789', '0.000');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planilla_c`
--

CREATE TABLE `planilla_c` (
  `id planilla_c` int(11) NOT NULL,
  `id_docente` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `punt_total` decimal(6,3) NOT NULL,
  `cod_ins` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `planilla_c`
--

INSERT INTO `planilla_c` (`id planilla_c`, `id_docente`, `fecha`, `punt_total`, `cod_ins`) VALUES
(1, 17, '2025-06-12', '27.000', NULL),
(2, 6, '2025-06-20', '88.000', NULL),
(3, 6, '2025-06-20', '16.000', NULL),
(4, 6, '2025-06-20', '9.000', NULL),
(5, 5, '2025-06-20', '9.000', NULL),
(6, 6, '2025-06-20', '9.000', '20250620001'),
(7, 6, '2025-06-20', '9.000', '20250620002'),
(8, 7, '2025-06-20', '9.000', NULL),
(9, 9, '2025-06-20', '9.000', '0'),
(10, 10, '2025-06-20', '9.000', '0'),
(11, 11, '2025-06-20', '9.000', '0'),
(12, 12, '2025-06-20', '9.000', 'I20250620001'),
(13, 12, '2025-06-20', '9.000', 'I20250620002'),
(14, 12, '2025-06-20', '16.000', 'I20250620003'),
(15, 12, '2025-06-20', '16.000', 'I20250620004'),
(16, 12, '2025-06-23', '2.500', 'I20250623001'),
(17, 12, '2025-06-23', '12.750', 'I20250623002'),
(18, 13, '2025-06-25', '0.000', 'I20250625001'),
(19, 14, '2025-06-26', '21.000', 'I20250626001'),
(20, 13, '2025-06-26', '0.000', 'I20250626002'),
(21, 15, '2025-06-26', '17.050', 'I20250626003'),
(22, 17, '2025-06-27', '17.500', 'I20250627001'),
(23, 18, '2025-06-27', '17.150', 'I20250627002'),
(24, 19, '2025-06-27', '17.500', 'I20250627003');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tribunal`
--

CREATE TABLE `tribunal` (
  `id` int(11) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `dni` varchar(20) NOT NULL,
  `cargo` varchar(50) NOT NULL,
  `materia` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tribunal`
--

INSERT INTO `tribunal` (`id`, `apellido`, `nombre`, `dni`, `cargo`, `materia`) VALUES
(11, 'Balmaceda', 'emmanuel', '32214371', 'Especialista', 'Practica Profesionalizante 2'),
(12, 'silva', 'Magali', '47285718', 'Externo', 'Practica Profesionalizante 2'),
(13, 'Antunez', 'Jenifer ', '45678908', 'Suplente 1', 'Practica Profesionalizante 2'),
(14, 'Videla', 'Juana', '32214379', 'Suplente 2', 'Practica Profesionalizante 2'),
(15, 'Funes', 'Maximiliano', '46544590', 'Especialista', 'Practica Profesionalizante 2');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `docentes`
--
ALTER TABLE `docentes`
  ADD PRIMARY KEY (`id_docente`);

--
-- Indices de la tabla `planilla_c`
--
ALTER TABLE `planilla_c`
  ADD PRIMARY KEY (`id planilla_c`),
  ADD KEY `fk_docente` (`id_docente`);

--
-- Indices de la tabla `tribunal`
--
ALTER TABLE `tribunal`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `docentes`
--
ALTER TABLE `docentes`
  MODIFY `id_docente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `planilla_c`
--
ALTER TABLE `planilla_c`
  MODIFY `id planilla_c` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `tribunal`
--
ALTER TABLE `tribunal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
