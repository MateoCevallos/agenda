-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-12-2026 a las 21:27:34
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
-- Base de datos: `db_agenda24`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contacto`
--

CREATE TABLE `contacto` (
  `cod_contacto` int(11) NOT NULL,
  `nom_contacto` varchar(200) NOT NULL,
  `ape_contacto` varchar(200) NOT NULL,
  `telefono_contacto` varchar(45) DEFAULT NULL,
  `email_contacto` varchar(45) DEFAULT NULL,
  `persona_cod_persona` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `contacto`
--

INSERT INTO `contacto` (`cod_contacto`, `nom_contacto`, `ape_contacto`, `telefono_contacto`, `email_contacto`, `persona_cod_persona`) VALUES
(1, 'Maria', 'Chunchun', '18000123457', 'maria@gmailcom', 1),
(2, 'Pepito', 'Perez', '999999', 'pepin@gmailcom', 2),
(7, 'Carlos', 'Cevallos', '0994271932', 'car65@gmail.com', 26);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `cod_persona` int(11) NOT NULL,
  `ci_persona` varchar(12) NOT NULL,
  `nom_persona` varchar(200) NOT NULL,
  `ape_persona` varchar(200) NOT NULL,
  `clave_persona` varchar(45) NOT NULL,
  `correo_persona` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`cod_persona`, `ci_persona`, `nom_persona`, `ape_persona`, `clave_persona`, `correo_persona`) VALUES
(1, '1803610920', 'fausto', 'viscaino', '123', 'fausto@hotmail.com'),
(2, '123456789', 'Maria', 'Chunchun', '456', 'maria@hotmail.com'),
(9, 'asdasdasdasd', 'asdasd56756765', 'asdasd', 'asdasd', 'asdasdasdasd'),
(13, '6666', 'Maria', 'Chunchun', '', ''),
(26, '2300753569', 'Mateo', 'Cevallos', '12345', 'matcev04@outlook.com'),
(27, '1010101010', 'Martin', 'Cevallos', '333', 'marcha@outlook.com'),
(28, '1111111111', 'Pepe', 'Juarez', '123', 'pe@outlook.com'),
(29, '2210273523', 'Pepa', 'Pig', '123456', 'pep@gmail.com'),
(31, '2300000000', 'Alisson', 'Carrasco', '123', 'ali@hotmail.com'),
(32, '2233997532', 'Mia', 'Cevallos', '123', 'matcev04@outlook.com'),
(33, '1122334455', 'John', 'Ruano', '1234', 'john@gmail.com');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `contacto`
--
ALTER TABLE `contacto`
  ADD PRIMARY KEY (`cod_contacto`),
  ADD KEY `fk_contacto_persona_idx` (`persona_cod_persona`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`cod_persona`),
  ADD UNIQUE KEY `ci_persona_UNIQUE` (`ci_persona`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `contacto`
--
ALTER TABLE `contacto`
  MODIFY `cod_contacto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `cod_persona` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `contacto`
--
ALTER TABLE `contacto`
  ADD CONSTRAINT `fk_contacto_persona` FOREIGN KEY (`persona_cod_persona`) REFERENCES `persona` (`cod_persona`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
