-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1:3306
-- Létrehozás ideje: 2026. Dec 12. 19:46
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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- A tábla adatainak kiíratása `alapanyagok`
--

INSERT INTO `alapanyagok` (`id`, `nev`, `kaloria`, `feherje`, `szenhidrat`) VALUES
(2, 'vaj', 0.00, 0.00, 0.00),
(3, 'sajt', 0.00, 0.00, 0.00),
(4, 'Kenyér', 12.00, 3.00, 4.00),
(5, 'görög joghurt', 0.00, 0.00, 0.00),
(6, 'kakaópor', 0.00, 0.00, 0.00),
(7, 'méz', 0.00, 0.00, 0.00),
(8, 'tojás', 0.00, 0.00, 0.00),
(9, 'vanília kivonat', 0.00, 0.00, 0.00),
(10, 'liszt teljes kiőrlésű', 0.00, 0.00, 0.00),
(11, 'sütőpor', 0.00, 0.00, 0.00),
(12, 'só', 0.00, 0.00, 0.00),
(13, 'vaníilia kivonat', 0.00, 0.00, 0.00),
(14, 'teljes kiőrlésű liszt', 0.00, 0.00, 0.00),
(15, 'fagyasztott bogyós gyümölcs', 0.00, 0.00, 0.00),
(16, 'kókuszjoghurt', 0.00, 0.00, 0.00),
(17, 'víz', 0.00, 0.00, 0.00),
(18, 'chiamag', 0.00, 0.00, 0.00),
(19, 'őrölt fahéj', 0.00, 0.00, 0.00),
(20, 'kókusztej', 0.00, 0.00, 0.00),
(21, 'kiwi', 0.00, 0.00, 0.00),
(22, 'stevia', 0.00, 0.00, 0.00),
(23, 'rizs', 0.00, 0.00, 0.00),
(24, 'olivaolaj', 0.00, 0.00, 0.00),
(25, 'csirkemellfilé', 0.00, 0.00, 0.00),
(26, 'bors', 0.00, 0.00, 0.00),
(27, 'őrölt paprika', 0.00, 0.00, 0.00),
(28, 'jégsaláta', 0.00, 0.00, 0.00),
(29, 'fehérretek', 0.00, 0.00, 0.00),
(30, 'paprika', 0.00, 0.00, 0.00),
(31, 'növényi jogjurt', 0.00, 0.00, 0.00),
(32, 'oregánó', 0.00, 0.00, 0.00),
(33, 'parajlevél', 0.00, 0.00, 0.00),
(34, 'zabkrém', 0.00, 0.00, 0.00),
(35, 'étkezési keményítő', 0.00, 0.00, 0.00),
(36, 'medvehagyma olajban eltett', 0.00, 0.00, 0.00),
(37, 'tönkölytészta', 0.00, 0.00, 0.00),
(38, 'laktózmentes mozzarella', 0.00, 0.00, 0.00),
(39, 'parmezán', 0.00, 0.00, 0.00),
(40, 'koktélparadicsom', 0.00, 0.00, 0.00);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `bevasarlolista`
--

DROP TABLE IF EXISTS `bevasarlolista`;
CREATE TABLE IF NOT EXISTS `bevasarlolista` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `nev` varchar(255) COLLATE utf8mb4_hungarian_ci NOT NULL,
  `mennyiseg` decimal(10,2) DEFAULT NULL,
  `egyseg` varchar(50) COLLATE utf8mb4_hungarian_ci DEFAULT NULL,
  `pipalva` tinyint(1) NOT NULL DEFAULT '0',
  `letrehozva` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- A tábla adatainak kiíratása `bevasarlolista`
--

INSERT INTO `bevasarlolista` (`id`, `user_id`, `nev`, `mennyiseg`, `egyseg`, `pipalva`, `letrehozva`) VALUES
(1, 3, 'görög joghurt', 200.00, 'g', 0, '2026-11-28 15:49:46'),
(2, 3, 'kakaópor', 50.00, 'g', 0, '2026-11-28 15:49:46'),
(3, 3, 'méz', 120.00, 'ml', 0, '2026-11-28 15:49:46'),
(4, 3, 'tojás', 2.00, 'db', 0, '2026-11-28 15:49:46'),
(5, 3, 'vanília kivonat', 1.00, 'tk', 0, '2026-11-28 15:49:46'),
(6, 3, 'liszt teljes kiőrlésű', 65.00, 'g', 0, '2026-11-28 15:49:46'),
(7, 3, 'sütőpor', 0.50, 'tk', 0, '2026-11-28 15:49:46'),
(8, 3, 'só', 0.20, 'tk', 0, '2026-11-28 15:49:46'),
(9, 3, 'fagyasztott bogyós gyümölcs', 400.00, 'g', 0, '2026-11-28 17:31:01'),
(10, 3, 'kókuszjoghurt', 400.00, 'g', 0, '2026-11-28 17:31:01'),
(11, 3, 'víz', 200.00, 'ml', 0, '2026-11-28 17:31:01'),
(12, 3, 'chiamag', 1.00, 'ek', 0, '2026-11-28 17:31:01'),
(13, 3, 'őrölt fahéj', 1.00, 'tk', 0, '2026-11-28 17:31:01'),
(14, 3, 'kókusztej', 800.00, 'ml', 0, '2026-11-28 17:38:21'),
(15, 3, 'chiamag', 80.00, 'g', 0, '2026-11-28 17:38:21'),
(16, 3, 'kiwi', 300.00, 'g', 0, '2026-11-28 17:38:21'),
(17, 3, 'stevia', 5.00, 'g', 0, '2026-11-28 17:38:21'),
(18, 3, 'parajlevél', 400.00, 'g', 0, '2026-11-28 17:51:19'),
(19, 3, 'zabkrém', 200.00, 'ml', 0, '2026-11-28 17:51:19'),
(20, 3, 'étkezési keményítő', 1.00, 'ek', 0, '2026-11-28 17:51:19'),
(21, 3, 'medvehagyma olajban eltett', 1.00, 'db', 0, '2026-11-28 17:51:19'),
(22, 3, 'só', 1.00, 'tk', 0, '2026-11-28 17:51:19'),
(23, 3, 'tönkölytészta', 320.00, 'g', 0, '2026-11-28 17:51:19'),
(24, 3, 'laktózmentes mozzarella', 120.00, 'g', 0, '2026-11-28 17:51:19'),
(25, 3, 'parmezán', 40.00, 'g', 0, '2026-11-28 17:51:19'),
(26, 3, 'koktélparadicsom', 10.00, 'dkg', 0, '2026-11-28 17:51:19'),
(27, 3, 'görög joghurt', 200.00, 'g', 0, '2026-12-05 09:24:15'),
(28, 3, 'kakaópor', 50.00, 'g', 0, '2026-12-05 09:24:15'),
(29, 3, 'méz', 120.00, 'ml', 0, '2026-12-05 09:24:15'),
(30, 3, 'tojás', 2.00, 'db', 0, '2026-12-05 09:24:15'),
(31, 3, 'vanília kivonat', 1.00, 'tk', 0, '2026-12-05 09:24:15'),
(32, 3, 'liszt teljes kiőrlésű', 65.00, 'g', 0, '2026-12-05 09:24:15'),
(33, 3, 'sütőpor', 0.50, 'tk', 0, '2026-12-05 09:24:15'),
(34, 3, 'só', 0.20, 'tk', 0, '2026-12-05 09:24:15');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `felhasznalok`
--

DROP TABLE IF EXISTS `felhasznalok`;
CREATE TABLE IF NOT EXISTS `felhasznalok` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nev` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(150) NOT NULL DEFAULT '',
  `jelszo` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- A tábla adatainak kiíratása `felhasznalok`
--

INSERT INTO `felhasznalok` (`id`, `nev`, `email`, `jelszo`) VALUES
(3, 'Edina', 'u.kovacsedina@gmail.com', 'December2026+');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `receptek`
--

DROP TABLE IF EXISTS `receptek`;
CREATE TABLE IF NOT EXISTS `receptek` (
  `id` int NOT NULL AUTO_INCREMENT,
  `felhasznalo_id` int DEFAULT NULL,
  `nev` varchar(200) NOT NULL,
  `kategoria` varchar(100) DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- A tábla adatainak kiíratása `receptek`
--

INSERT INTO `receptek` (`id`, `felhasznalo_id`, `nev`, `kategoria`, `feltolto_nev`, `fokategoria`, `alkategoria`, `etkezes_tipusa`, `elkeszitesi_ido`, `nehezsegi_szint`, `adag_szam`, `leiras`, `glutenmentes`, `tejmentes`, `cukormentes`, `letrehozas_ideje`) VALUES
(1, NULL, 'Vajas kenyér', NULL, 'Felhasználó', 'Kenyér', 'Kenyeres vaj', 'Reggeli, Ebéd, Vacsora', '4 perc', 'Könnyű', 3, 'gsjgdcjhgcsdhg', 1, 1, 1, '2026-11-01 12:42:17'),
(2, NULL, 'Brownie', NULL, 'Felhasználó', 'Sütemény', 'édes', 'Desszert', '30 perc', 'könnyű', 4, '20×20 cm-es tepsi\r\nKeverőtál\r\nHabverő vagy villás tál keveréshez\r\nSütőpapír\r\nElőmelegítjük a sütőt 180 °C-ra, és béleljük ki a tepsit sütőpapírral.\r\nEgy tálban alaposan keverjük össze a görög joghurtot, kakaóport, mézet, tojásokat és a vaníliát. Az állag legyen sima.\r\nEgy másik tálban vegyítsük a lisztet, sütőport és sót.\r\nÓvatosan adjuk hozzá a száraz hozzávalókat a nedves keverékhez, és keverjük simára. Ne keverjük túl, csak annyira, hogy az összes hozzávaló jól vegyüljön.\r\nAz így kapott masszát öntsük a tepsibe, és egy spatula segítségével simítsuk el a tetejét.\r\nSüsd a brownies-t 25-30 percig, amíg a teteje szilárd lesz, és a szélek el kezdik elválni a tepsitől.\r\nHagyjuk hűlni, majd szeleteljük fel.', 1, 1, 1, '2026-11-22 15:43:29'),
(4, 3, 'Bogyós gyümölcsös Smoothey', NULL, 'Edina', 'Reggeli', 'édes', 'Reggeli', '15 perc', 'Könnyű', 2, 'A fagyasztott gyümölcsöt vegyük ki a fagyasztóból, és olvasszuk fel picit, majd öntsük a turmixgép kelyhébe. Öntsük fel laktózmentes joghurttal és vízzel. Adjuk hozzá a chiamagot és a fahéjat, majd turmixoljuk krémes állagúra egy nagy teljesítményű turmixgép segítségével.\r\n\r\nJavaslat: A bogyós gyümölcsök lehetnek: eper, szeder, ribizli, málna – vagy ezek keveréke is.', 1, 1, 1, '2026-11-28 15:56:47'),
(5, 3, 'Kiwis chiapuding kókusztejjel', NULL, 'Edina', 'Desszert', 'édes', 'Desszert', '15 perc', 'Könnyű', 2, 'A chiamagot keverjük el a kókusztejjel és a steviával. Tegyük hűtőbe legalább 3–4 órára (vagy egy éjszakára). Tálalás előtt keverjük jól át, osszuk 4 adagra, majd halmozzuk rá a tisztított és felkockázott kiwit. Hidegen fogyasszuk.\r\n\r\nJavaslat: Kókusztejből a natúr és hozzáadott cukrot nem tartalmazót válasszuk.', 1, 1, 1, '2026-11-28 15:58:46'),
(6, 3, 'Tortilla rizs alapú', NULL, 'Edina', 'Ebéd', 'sós', 'Ebéd', '30 perc', 'közepesen nehéz', 4, 'ortilla:\r\n\r\nA főtt rizst 1 db tojással, 12 g olajjal és a 60 g vízzel összeturmixoljuk. Egy sűrű palacsintatésztát kapunk. Forró teflonserpenyőben mindkét oldalát kisütjük, mint egy palacsintát. A méretétől föggően 4-6 db lesz.\r\n\r\nTöltelék:\r\nA csirkemellet vékony csíkokra vágjuk, befűszerezzük sóval, borssal és pirospaprikával. Egy forró serpenyőben kevés olajon pirosra sütjük.\r\n\r\nÖntet:\r\nA joghurtot kikeverjük az oregánóval.\r\n\r\nTálalási tippek:\r\nA rizs alapú tortillát megtöltjük a zöldségekkel, a hússal, és meglocsoljuk a fűszeres joghurttal. A tortillákat vegyesen más töltelékkel is fogyaszthatjuk, pl: főtt tojással vagy hallal is. A maradék főtt rizsköretet is felhasználhatjuk.', 1, 1, 1, '2026-11-28 16:07:05'),
(7, 3, 'Spenótos tészta parajlevéllel', 'Vacsora', NULL, NULL, NULL, NULL, '30', NULL, 4, 'A spenótot az olívaolajon megpároljuk, ízesítjük sóval, apróra vágott medvehagymával. A zabkrémből a habaráshoz félreteszünk néhány evőkanálnyit, a többit a spenóthoz adjuk. Elkészítjük a habarást: az étkezési keményítőt kevés hideg vízzel csomómentesre keverjük, váltogatva hozzáadunk 1-2 evőkanálnyi zabtejszínt és néhány evőkanálnyit a spenótból, majd a maradék zabtejszínt is, majd az egész habarást a főzelékhez csurgatjuk. Pár percig szelíd tűz mellett főzzük. A tésztát előírás szerint megfőzzük, és leöntjük a parajos szósszal.\r\n\r\nTipp: Szezonban a medvehagyma lehet friss is, de helyettesíthetjük 1 csokor metélőhagymával vagy kínai fokhagymával is. A tönkölytészta helyett használhatunk – étrendi korlátoktól függően – rizstésztát, energiaszegény étrendben 40-50 g tésztával számoljunk adagonként. A laktózmentes mozzarellát és parmezánt – étrendi korlátoktól függően – kiválthatjuk növényi sajtokkal is.\r\n\r\nTálalási tippek:', 1, 0, 1, '2026-11-28 17:18:35');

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
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- A tábla adatainak kiíratása `recept_alapanyagok`
--

INSERT INTO `recept_alapanyagok` (`id`, `recept_id`, `alapanyag_id`, `mennyiseg`, `egyseg`) VALUES
(2, 1, 2, 1.00, 'g'),
(3, 1, 3, 2.00, 'g'),
(4, 2, 5, 200.00, 'g'),
(5, 2, 6, 50.00, 'g'),
(6, 2, 7, 120.00, 'ml'),
(7, 2, 8, 2.00, 'db'),
(8, 2, 9, 1.00, 'tk'),
(9, 2, 10, 65.00, 'g'),
(10, 2, 11, 0.50, 'tk'),
(11, 2, 12, 0.20, 'tk'),
(20, 4, 15, 400.00, 'g'),
(21, 4, 16, 400.00, 'g'),
(22, 4, 17, 200.00, 'ml'),
(23, 4, 18, 1.00, 'ek'),
(24, 4, 19, 1.00, 'tk'),
(25, 5, 20, 800.00, 'ml'),
(26, 5, 18, 80.00, 'g'),
(27, 5, 21, 300.00, 'g'),
(28, 5, 22, 5.00, 'g'),
(29, 6, 23, 200.00, 'g'),
(30, 6, 8, 1.00, 'db'),
(31, 6, 24, 12.00, 'ml'),
(32, 6, 17, 1.00, 'ml'),
(33, 6, 12, 1.00, 'tk'),
(34, 6, 25, 300.00, 'g'),
(35, 6, 26, 1.00, 'tk'),
(36, 6, 27, 1.00, 'tk'),
(37, 6, 28, 100.00, 'g'),
(38, 6, 29, 80.00, 'g'),
(39, 6, 30, 40.00, 'g'),
(40, 6, 31, 80.00, 'g'),
(41, 6, 32, 1.00, 'tk'),
(42, 7, 33, 400.00, 'g'),
(43, 7, 34, 200.00, 'ml'),
(44, 7, 35, 1.00, 'ek'),
(45, 7, 36, 1.00, 'db'),
(46, 7, 12, 1.00, 'tk'),
(47, 7, 37, 320.00, 'g'),
(48, 7, 38, 120.00, 'g'),
(49, 7, 39, 40.00, 'g'),
(50, 7, 40, 10.00, 'dkg');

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
