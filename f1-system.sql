-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-04-2026 a las 06:55:47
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
-- Base de datos: `f1-system`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carreras`
--

CREATE TABLE `carreras` (
  `id` int(11) NOT NULL,
  `nombre_carrera` varchar(100) DEFAULT NULL,
  `pais` varchar(100) DEFAULT NULL,
  `fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carreras`
--

INSERT INTO `carreras` (`id`, `nombre_carrera`, `pais`, `fecha`) VALUES
(1, 'GP de Australia', 'Australia', '2026-03-08'),
(2, 'GP de China', 'China', '2026-03-15'),
(3, 'GP de Japon', 'Japon', '2026-03-29'),
(4, 'GP de Miami', 'Estados Unidos', '2026-05-03'),
(5, 'GP de Canada', 'Canada', '2026-05-24'),
(6, 'GP de Monaco', 'Monaco', '2026-06-07'),
(7, 'GP de Barcelona-Catalunya', 'Espana', '2026-06-14'),
(8, 'GP de Austria', 'Austria', '2026-06-28'),
(9, 'GP de Gran Bretana', 'Reino Unido', '2026-07-05'),
(10, 'GP de Belgica', 'Belgica', '2026-07-19'),
(11, 'GP de Hungria', 'Hungria', '2026-07-26'),
(12, 'GP de Paises Bajos', 'Paises Bajos', '2026-08-23'),
(13, 'GP de Italia', 'Italia', '2026-09-06'),
(14, 'GP de Espana (Madrid)', 'Espana', '2026-09-13'),
(15, 'GP de Azerbaiyan', 'Azerbaiyan', '2026-09-26'),
(16, 'GP de Singapur', 'Singapur', '2026-10-11'),
(17, 'GP de Estados Unidos', 'Estados Unidos', '2026-10-25'),
(18, 'GP de la Ciudad de Mexico', 'Mexico', '2026-11-01'),
(19, 'GP de Sao Paulo', 'Brasil', '2026-11-08'),
(20, 'GP de Las Vegas', 'Estados Unidos', '2026-11-21'),
(21, 'GP de Qatar', 'Qatar', '2026-11-29'),
(22, 'GP de Abu Dhabi', 'Emiratos Arabes Unidos', '2026-12-06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pilotos`
--

CREATE TABLE `pilotos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `escuderia` varchar(100) DEFAULT NULL,
  `numero_piloto` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pilotos`
--

INSERT INTO `pilotos` (`id`, `nombre`, `escuderia`, `numero_piloto`) VALUES
(1, 'Lando Norris', 'McLaren', 1),
(2, 'Oscar Piastri', 'McLaren', 81),
(3, 'George Russell', 'Mercedes', 63),
(4, 'Andrea Kimi Antonelli', 'Mercedes', 12),
(5, 'Max Verstappen', 'Oracle Red Bull Racing', 3),
(6, 'Isack Hadjar', 'Oracle Red Bull Racing', 6),
(7, 'Charles Leclerc', 'Ferrari', 16),
(8, 'Lewis Hamilton', 'Ferrari', 44),
(9, 'Fernando Alonso', 'Aston Martin', 14),
(10, 'Lance Stroll', 'Aston Martin', 18),
(11, 'Carlos Sainz Jr.', 'Williams', 55),
(12, 'Alexander Albon', 'Williams', 23),
(13, 'Pierre Gasly', 'Alpine', 10),
(15, 'Franco Colapinto', 'Alpine', 43),
(16, 'Nico Hulkenberg', 'Audi', 27),
(17, 'Gabriel Bortoleto', 'Audi', 5),
(18, 'Liam Lawson', 'Visa Cash App Racing Bulls', 30),
(19, 'Arvid Lindblad', 'Visa Cash App Racing Bulls', 41),
(20, 'Esteban Ocon', 'Haas', 31),
(21, 'Oliver Bearman', 'Haas', 87),
(22, 'Sergio Perez', 'Cadillac', 11),
(23, 'Valtteri Bottas', 'Cadillac', 77),
(25, 'Yuki Tsunoda', 'Oracle Red Bull Racing', 22);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resultados`
--

CREATE TABLE `resultados` (
  `id` int(11) NOT NULL,
  `piloto_id` int(11) DEFAULT NULL,
  `carrera_id` int(11) DEFAULT NULL,
  `posicion_final` int(11) DEFAULT NULL,
  `vueltas_completadas` int(11) DEFAULT NULL,
  `pit_stop` tinyint(1) DEFAULT NULL,
  `puntos` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `resultados`
--

INSERT INTO `resultados` (`id`, `piloto_id`, `carrera_id`, `posicion_final`, `vueltas_completadas`, `pit_stop`, `puntos`) VALUES
(11, 3, 1, 1, 58, 1, 25),
(12, 4, 1, 2, 58, 1, 18),
(13, 7, 1, 3, 58, 1, 15),
(14, 8, 1, 4, 58, 1, 12),
(15, 1, 1, 5, 58, 1, 10),
(16, 5, 1, 6, 58, 1, 8),
(17, 21, 1, 7, 57, 1, 8),
(18, 19, 1, 8, 57, 1, 4),
(19, 17, 1, 9, 57, 1, 2),
(20, 13, 1, 10, 57, 1, 1),
(21, 20, 1, 11, 57, 1, 0),
(22, 12, 1, 12, 57, 1, 0),
(23, 18, 1, 13, 57, 1, 0),
(24, 15, 1, 14, 56, 1, 0),
(25, 11, 1, 15, 56, 1, 0),
(26, 22, 1, 16, 55, 1, 0),
(27, 10, 1, 17, 43, 1, 0),
(28, 9, 1, 18, 21, 1, 0),
(29, 23, 1, 19, 14, 1, 0),
(30, 6, 1, 20, 10, 1, 0),
(33, 4, 2, 1, 56, 1, 25),
(34, 3, 2, 2, 56, 1, 18),
(35, 8, 2, 3, 56, 1, 15),
(39, 7, 2, 4, 56, 1, 12),
(40, 21, 2, 5, 56, 1, 10),
(41, 13, 2, 6, 56, 1, 8),
(42, 18, 2, 7, 56, 1, 6),
(43, 6, 2, 8, 56, 1, 4),
(44, 11, 2, 9, 55, 1, 2),
(45, 15, 2, 10, 55, 1, 1),
(46, 16, 2, 11, 55, 1, 0),
(47, 19, 2, 12, 55, 1, 0),
(48, 23, 2, 13, 55, 1, 0),
(49, 20, 2, 14, 55, 1, 0),
(50, 22, 2, 15, 55, 1, 0),
(51, 5, 2, 16, 45, 1, 0),
(52, 9, 2, 17, 45, 1, 0),
(53, 10, 2, 18, 9, 1, 0),
(57, 4, 3, 1, 53, 1, 25),
(58, 2, 3, 2, 53, 1, 18),
(59, 7, 3, 3, 53, 1, 15),
(60, 3, 3, 4, 53, 1, 12),
(61, 1, 3, 5, 53, 1, 10),
(62, 8, 3, 6, 53, 1, 8),
(63, 13, 3, 7, 53, 1, 6),
(64, 5, 3, 8, 53, 1, 4),
(65, 18, 3, 9, 53, 1, 2),
(66, 20, 3, 10, 53, 1, 1),
(67, 16, 3, 11, 53, 1, 0),
(68, 6, 3, 12, 53, 1, 0),
(69, 17, 3, 13, 53, 1, 0),
(70, 19, 3, 14, 53, 1, 0),
(71, 11, 3, 15, 53, 1, 0),
(72, 15, 3, 16, 53, 1, 0),
(73, 22, 3, 17, 53, 1, 0),
(74, 9, 3, 18, 52, 1, 0),
(75, 23, 3, 19, 52, 1, 0),
(78, 12, 3, 20, 51, 1, 0),
(79, 10, 3, 21, 30, 1, 0),
(80, 21, 3, 22, 19, 1, 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carreras`
--
ALTER TABLE `carreras`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pilotos`
--
ALTER TABLE `pilotos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_piloto` (`numero_piloto`);

--
-- Indices de la tabla `resultados`
--
ALTER TABLE `resultados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `piloto_id` (`piloto_id`),
  ADD KEY `carrera_id` (`carrera_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carreras`
--
ALTER TABLE `carreras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `pilotos`
--
ALTER TABLE `pilotos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `resultados`
--
ALTER TABLE `resultados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `resultados`
--
ALTER TABLE `resultados`
  ADD CONSTRAINT `resultados_ibfk_1` FOREIGN KEY (`piloto_id`) REFERENCES `pilotos` (`id`),
  ADD CONSTRAINT `resultados_ibfk_2` FOREIGN KEY (`carrera_id`) REFERENCES `carreras` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
