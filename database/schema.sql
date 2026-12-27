SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `bunnystone`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `css`
--

CREATE TABLE `css` (
  `cssID` int(50) NOT NULL,
  `cssTipus` varchar(50) NOT NULL,
  `cssFejlec` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `faj`
--

CREATE TABLE `faj` (
  `fajID` int(11) NOT NULL,
  `fajNév` text NOT NULL,
  `fajSzín` text NOT NULL,
  `fajLeiras` text NOT NULL,
  `kortalan` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `felhasználó`
--

CREATE TABLE `felhasználó` (
  `felhasználóID` int(50) NOT NULL,
  `Felhasználónév` varchar(200) NOT NULL,
  `Jelszó` varchar(200) NOT NULL,
  `css` varchar(50) NOT NULL,
  `rendezes` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `hsz`
--

CREATE TABLE `hsz` (
  `hszID` int(50) NOT NULL,
  `szálID` int(50) NOT NULL,
  `multiID` int(50) NOT NULL,
  `hszSzoveg` text NOT NULL,
  `hszDatum` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `instagram_poszt`
--

CREATE TABLE `instagram_poszt` (
  `instagramPosztID` int(11) NOT NULL,
  `multiID` int(11) NOT NULL,
  `kepURL` text NOT NULL,
  `leiras` text DEFAULT NULL,
  `likeok` int(11) NOT NULL DEFAULT 0,
  `datum` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `instagram_profil`
--

CREATE TABLE `instagram_profil` (
  `instagramProfilID` int(11) NOT NULL,
  `multiID` int(11) NOT NULL,
  `instagramNev` varchar(100) NOT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT 0,
  `profilKep` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `kovetok` int(11) NOT NULL DEFAULT 0,
  `kovetettek` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `instagram_sztori`
--

CREATE TABLE `instagram_sztori` (
  `instagramSztoriID` int(11) NOT NULL,
  `multiID` int(11) NOT NULL,
  `kepURL` text DEFAULT NULL,
  `leiras` text DEFAULT NULL,
  `datum` datetime NOT NULL DEFAULT current_timestamp(),
  `lejart` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `instagram_sztori_album`
--

CREATE TABLE `instagram_sztori_album` (
  `instagramSztoriAlbumID` int(11) NOT NULL,
  `multiID` int(11) NOT NULL,
  `nev` varchar(100) NOT NULL,
  `boritoURL` text DEFAULT NULL,
  `sorrend` int(11) NOT NULL DEFAULT 0,
  `letrehozva` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `instagram_sztori_album_elem`
--

CREATE TABLE `instagram_sztori_album_elem` (
  `instagramSztoriAlbumID` int(11) NOT NULL,
  `instagramSztoriID` int(11) NOT NULL,
  `sorrend` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `karakter_statusz`
--

CREATE TABLE `karakter_statusz` (
  `statuszID` int(11) NOT NULL,
  `statuszKod` varchar(255) DEFAULT NULL,
  `statuszNev` varchar(255) DEFAULT NULL,
  `sorrend` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `location`
--

CREATE TABLE `location` (
  `locationID` int(11) NOT NULL,
  `locationName` varchar(100) NOT NULL,
  `locationDesc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `multi`
--

CREATE TABLE `multi` (
  `multiID` int(11) NOT NULL,
  `multiNev` varchar(200) NOT NULL,
  `multiKep` varchar(200) NOT NULL,
  `multiET` text NOT NULL,
  `multiSzul` date NOT NULL,
  `multiValt` date NOT NULL,
  `fajID` int(11) NOT NULL,
  `playby` varchar(50) NOT NULL,
  `multiMagassag` int(50) NOT NULL,
  `multiCsaladi` varchar(50) NOT NULL,
  `multiHoroszkop` varchar(50) NOT NULL,
  `multiSzex` varchar(50) NOT NULL,
  `multiStatusz` varchar(50) NOT NULL,
  `userID` int(50) NOT NULL,
  `valtottAstro` varchar(11) DEFAULT NULL,
  `multiStatuszID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `signo`
--

CREATE TABLE `signo` (
  `signoID` int(11) NOT NULL,
  `multiID` int(11) DEFAULT NULL,
  `signoTop` mediumtext DEFAULT NULL,
  `signoBottom` mediumtext DEFAULT NULL,
  `szálID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `szál`
--

CREATE TABLE `szál` (
  `szálID` int(11) NOT NULL,
  `szálNév` varchar(200) NOT NULL,
  `témaID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `tool`
--

CREATE TABLE `tool` (
  `toolID` int(11) NOT NULL,
  `toolName` varchar(50) NOT NULL,
  `toolDesc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `téma`
--

CREATE TABLE `téma` (
  `témaID` int(11) NOT NULL,
  `témaNév` varchar(200) NOT NULL,
  `témaKép` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `css`
--
ALTER TABLE `css`
  ADD PRIMARY KEY (`cssID`);

--
-- A tábla indexei `faj`
--
ALTER TABLE `faj`
  ADD PRIMARY KEY (`fajID`);

--
-- A tábla indexei `felhasználó`
--
ALTER TABLE `felhasználó`
  ADD PRIMARY KEY (`felhasználóID`);

--
-- A tábla indexei `hsz`
--
ALTER TABLE `hsz`
  ADD PRIMARY KEY (`hszID`);

--
-- A tábla indexei `instagram_poszt`
--
ALTER TABLE `instagram_poszt`
  ADD PRIMARY KEY (`instagramPosztID`);

--
-- A tábla indexei `instagram_profil`
--
ALTER TABLE `instagram_profil`
  ADD PRIMARY KEY (`instagramProfilID`),
  ADD UNIQUE KEY `unique_multi_instagram` (`multiID`);

--
-- A tábla indexei `instagram_sztori`
--
ALTER TABLE `instagram_sztori`
  ADD PRIMARY KEY (`instagramSztoriID`),
  ADD KEY `multiID` (`multiID`),
  ADD KEY `lejart` (`lejart`);

--
-- A tábla indexei `instagram_sztori_album`
--
ALTER TABLE `instagram_sztori_album`
  ADD PRIMARY KEY (`instagramSztoriAlbumID`),
  ADD KEY `multiID` (`multiID`);

--
-- A tábla indexei `instagram_sztori_album_elem`
--
ALTER TABLE `instagram_sztori_album_elem`
  ADD PRIMARY KEY (`instagramSztoriAlbumID`,`instagramSztoriID`),
  ADD KEY `instagramSztoriID` (`instagramSztoriID`);

--
-- A tábla indexei `karakter_statusz`
--
ALTER TABLE `karakter_statusz`
  ADD PRIMARY KEY (`statuszID`);

--
-- A tábla indexei `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`locationID`);

--
-- A tábla indexei `multi`
--
ALTER TABLE `multi`
  ADD PRIMARY KEY (`multiID`);

--
-- A tábla indexei `signo`
--
ALTER TABLE `signo`
  ADD PRIMARY KEY (`signoID`);

--
-- A tábla indexei `szál`
--
ALTER TABLE `szál`
  ADD PRIMARY KEY (`szálID`);

--
-- A tábla indexei `tool`
--
ALTER TABLE `tool`
  ADD PRIMARY KEY (`toolID`);

--
-- A tábla indexei `téma`
--
ALTER TABLE `téma`
  ADD PRIMARY KEY (`témaID`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `css`
--
ALTER TABLE `css`
  MODIFY `cssID` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `faj`
--
ALTER TABLE `faj`
  MODIFY `fajID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `felhasználó`
--
ALTER TABLE `felhasználó`
  MODIFY `felhasználóID` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `hsz`
--
ALTER TABLE `hsz`
  MODIFY `hszID` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `instagram_poszt`
--
ALTER TABLE `instagram_poszt`
  MODIFY `instagramPosztID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `instagram_profil`
--
ALTER TABLE `instagram_profil`
  MODIFY `instagramProfilID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `instagram_sztori`
--
ALTER TABLE `instagram_sztori`
  MODIFY `instagramSztoriID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `instagram_sztori_album`
--
ALTER TABLE `instagram_sztori_album`
  MODIFY `instagramSztoriAlbumID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `karakter_statusz`
--
ALTER TABLE `karakter_statusz`
  MODIFY `statuszID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `location`
--
ALTER TABLE `location`
  MODIFY `locationID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `multi`
--
ALTER TABLE `multi`
  MODIFY `multiID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `signo`
--
ALTER TABLE `signo`
  MODIFY `signoID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `szál`
--
ALTER TABLE `szál`
  MODIFY `szálID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `tool`
--
ALTER TABLE `tool`
  MODIFY `toolID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `téma`
--
ALTER TABLE `téma`
  MODIFY `témaID` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
