-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1:3306
-- Létrehozás ideje: 2026. Nov 01. 14:05
-- Kiszolgáló verziója: 8.4.7
-- PHP verzió: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `szakacskonyv0_db`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `alapanyagok`
--

DROP TABLE IF EXISTS `alapanyagok`;
CREATE TABLE IF NOT EXISTS `alapanyagok` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nev` varchar(150) NOT NULL,
  `kaloria` decimal(10,2) DEFAULT '0.00',
  `feherje` decimal(10,2) DEFAULT '0.00',
  `szenhidrat` decimal(10,2) DEFAULT '0.00',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- A tábla adatainak kiíratása `alapanyagok`
--

INSERT INTO `alapanyagok` (`id`, `nev`, `kaloria`, `feherje`, `szenhidrat`) VALUES
(2, 'vaj', 0.00, 0.00, 0.00),
(3, 'sajt', 0.00, 0.00, 0.00),
(4, 'Kenyér', 12.00, 3.00, 4.00);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `felhasznalok`
--

DROP TABLE IF EXISTS `felhasznalok`;
CREATE TABLE IF NOT EXISTS `felhasznalok` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nev` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `jelszo` varchar(255) NOT NULL,
  `letrehozas_ideje` date DEFAULT (curdate()),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- A tábla adatainak kiíratása `felhasznalok`
--

INSERT INTO `felhasznalok` (`id`, `nev`, `email`, `jelszo`, `letrehozas_ideje`) VALUES
(1, 'Felhasználó', 'Zsodina@gmail.com', 'Admin2026*', '2026-01-01');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `receptek`
--

DROP TABLE IF EXISTS `receptek`;
CREATE TABLE IF NOT EXISTS `receptek` (
  `id` int NOT NULL AUTO_INCREMENT,
  `felhasznalo_id` int DEFAULT NULL,
  `nev` varchar(200) NOT NULL,
  `feltolto_nev` varchar(100) DEFAULT NULL,
  `fokategoria` varchar(100) DEFAULT NULL,
  `alkategoria` varchar(100) DEFAULT NULL,
  `etkezes_tipusa` varchar(150) DEFAULT NULL,
  `elkeszitesi_ido` varchar(50) DEFAULT NULL,
  `nehezsegi_szint` varchar(50) DEFAULT NULL,
  `adag_szam` int DEFAULT '4',
  `leiras` text NOT NULL,
  `glutenmentes` tinyint(1) DEFAULT '0',
  `tejmentes` tinyint(1) DEFAULT '0',
  `cukormentes` tinyint(1) DEFAULT '0',
  `letrehozas_ideje` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `felhasznalo_id` (`felhasznalo_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- A tábla adatainak kiíratása `receptek`
--

INSERT INTO `receptek` (`id`, `felhasznalo_id`, `nev`, `feltolto_nev`, `fokategoria`, `alkategoria`, `etkezes_tipusa`, `elkeszitesi_ido`, `nehezsegi_szint`, `adag_szam`, `leiras`, `glutenmentes`, `tejmentes`, `cukormentes`, `letrehozas_ideje`) VALUES
(1, 1, 'Vajas kenyér', 'Felhasználó', 'Kenyér', 'Kenyeres vaj', 'Reggeli, Ebéd, Vacsora', '4 perc', 'Könnyű', 3, 'gsjgdcjhgcsdhg', 1, 1, 1, '2026-11-01 12:42:17');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `recept_alapanyagok`
--

DROP TABLE IF EXISTS `recept_alapanyagok`;
CREATE TABLE IF NOT EXISTS `recept_alapanyagok` (
  `id` int NOT NULL AUTO_INCREMENT,
  `recept_id` int NOT NULL,
  `alapanyag_id` int NOT NULL,
  `mennyiseg` decimal(10,2) NOT NULL,
  `egyseg` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `recept_id` (`recept_id`),
  KEY `alapanyag_id` (`alapanyag_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- A tábla adatainak kiíratása `recept_alapanyagok`
--

INSERT INTO `recept_alapanyagok` (`id`, `recept_id`, `alapanyag_id`, `mennyiseg`, `egyseg`) VALUES
(2, 1, 2, 1.00, 'g'),
(3, 1, 3, 2.00, 'g');

--
-- Megkötések a kiírt táblákhoz
--

--
-- Megkötések a táblához `receptek`
--
ALTER TABLE `receptek`
  ADD CONSTRAINT `receptek_ibfk_1` FOREIGN KEY (`felhasznalo_id`) REFERENCES `felhasznalok` (`id`) ON DELETE SET NULL;

--
-- Megkötések a táblához `recept_alapanyagok`
--
ALTER TABLE `recept_alapanyagok`
  ADD CONSTRAINT `recept_alapanyagok_ibfk_1` FOREIGN KEY (`recept_id`) REFERENCES `receptek` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recept_alapanyagok_ibfk_2` FOREIGN KEY (`alapanyag_id`) REFERENCES `alapanyagok` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
