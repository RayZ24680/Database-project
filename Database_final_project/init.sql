-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2026 at 02:08 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `realmofheroes`
--

-- --------------------------------------------------------

--
-- Table structure for table `armor`
--

CREATE TABLE `armor` (
  `Artifact_ID` int(11) NOT NULL,
  `Name` varchar(30) NOT NULL,
  `Stats` int(11) NOT NULL,
  `Price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `armor`
--

INSERT INTO `armor` (`Artifact_ID`, `Name`, `Stats`, `Price`) VALUES
(11, 'Dawnwarden Plate', 201, 400),
(12, 'Ranger Leather', 202, 280),
(13, 'Emberweave Robes', 203, 250),
(14, 'Shadowhide Vest', 204, 300),
(15, 'Stoneguard Bulwark', 205, 500);

-- --------------------------------------------------------

--
-- Table structure for table `armorstats`
--

CREATE TABLE `armorstats` (
  `Stat_ID` int(11) NOT NULL,
  `Durability` int(11) NOT NULL,
  `Defense` int(11) NOT NULL,
  `Thorns` int(11) NOT NULL,
  `ImpairMovement` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `armorstats`
--

INSERT INTO `armorstats` (`Stat_ID`, `Durability`, `Defense`, `Thorns`, `ImpairMovement`) VALUES
(201, 160, 22, 2, 5),
(202, 100, 12, 0, 1),
(203, 70, 7, 0, 0),
(204, 90, 10, 1, 0),
(205, 220, 35, 5, 8);

-- --------------------------------------------------------

--
-- Table structure for table `charactermoves`
--

CREATE TABLE `charactermoves` (
  `CharcterID` int(11) NOT NULL,
  `MoveID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `charactermoves`
--

INSERT INTO `charactermoves` (`CharcterID`, `MoveID`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 1),
(2, 4),
(2, 5),
(3, 1),
(3, 6),
(3, 7),
(4, 1),
(4, 8),
(4, 9),
(5, 1),
(5, 10),
(5, 11);

-- --------------------------------------------------------

--
-- Table structure for table `characters`
--

CREATE TABLE `characters` (
  `ID` int(11) NOT NULL,
  `Name` varchar(25) NOT NULL,
  `Class` varchar(11) NOT NULL,
  `WeaponType` varchar(11) NOT NULL,
  `Stats` int(11) NOT NULL,
  `Description` text NOT NULL,
  `Image` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `characters`
--

INSERT INTO `characters` (`ID`, `Name`, `Class`, `WeaponType`, `Stats`, `Description`, `Image`) VALUES
(1, 'Aldric Dawnblade', 'Swordsman', 'Sword', 1, 'A disciplined frontline swordsman who balances offense and defense.', 'img\\aldric_01_standing.png'),
(2, 'Lyra Windshot', 'Archer', 'Bow', 2, 'A swift archer who controls distance and slows approaching enemies.', 'img\\lyra_01_standing.png'),
(3, 'Mira Emberveil', 'Mage', 'Staff', 3, 'A fragile mage with a large mana reserve and elemental attacks.', 'img\\mira_01_standing.png'),
(4, 'Kael Nightstep', 'Assassin', 'Dagger', 4, 'A fast assassin who trades resilience for burst damage.', 'img\\kael_01_standing.png'),
(5, 'Borin Stoneguard', 'Tank', 'Hammer', 5, 'A durable tank that absorbs attacks and disrupts enemies.', 'img\\borin_01_standing.png');

-- --------------------------------------------------------

--
-- Table structure for table `characterstats`
--

CREATE TABLE `characterstats` (
  `Stat_ID` int(11) NOT NULL,
  `Health` int(11) NOT NULL,
  `Defense` int(11) NOT NULL,
  `Strength` int(11) NOT NULL,
  `Mana` int(11) NOT NULL,
  `Speed` int(11) NOT NULL,
  `range` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `characterstats`
--

INSERT INTO `characterstats` (`Stat_ID`, `Health`, `Defense`, `Strength`, `Mana`, `Speed`, `range`) VALUES
(1, 150, 30, 28, 40, 18, 1),
(2, 100, 16, 24, 60, 30, 8),
(3, 85, 12, 14, 150, 22, 7),
(4, 95, 14, 30, 65, 38, 1),
(5, 210, 45, 22, 30, 10, 1),
(401, 0, 10, 0, 0, 0, 0),
(402, -24, 0, 0, 0, 0, 0),
(403, -12, -8, 0, 0, 0, 0),
(404, -26, 0, 0, 0, 0, 0),
(405, -10, 0, 0, 0, -6, 0),
(406, -30, 0, 0, 0, 0, 0),
(407, -12, 0, 0, 0, -8, 0),
(408, -28, 0, 0, 0, 0, 0),
(409, 0, 0, 6, 0, 8, 0),
(410, -20, 0, 0, 0, -4, 0),
(411, 0, 18, 0, 0, -3, 0);

-- --------------------------------------------------------

--
-- Table structure for table `compare`
--

CREATE TABLE `compare` (
  `Weak` varchar(20) NOT NULL,
  `Strong` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `compare`
--

INSERT INTO `compare` (`Weak`, `Strong`) VALUES
('Archer', 'Swordsman'),
('Assassin', 'Tank'),
('Mage', 'Assassin'),
('Swordsman', 'Mage'),
('Tank', 'Archer');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `Artifact_ID` int(11) NOT NULL,
  `Name` varchar(30) NOT NULL,
  `Stats` int(11) NOT NULL,
  `Price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`Artifact_ID`, `Name`, `Stats`, `Price`) VALUES
(16, 'Ruby Heart Pendant', 301, 220),
(17, 'Windrunner Charm', 302, 240),
(18, 'Sapphire Focus', 303, 260),
(19, 'Fang Signet', 304, 280),
(20, 'Giant\'s Resolve', 305, 300);

-- --------------------------------------------------------

--
-- Table structure for table `itemstats`
--

CREATE TABLE `itemstats` (
  `Stat_ID` int(11) NOT NULL,
  `Durability` int(11) NOT NULL,
  `Health` int(11) NOT NULL,
  `Damage` int(11) NOT NULL,
  `Strength` int(11) NOT NULL,
  `Speed` int(11) NOT NULL,
  `Mana` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `itemstats`
--

INSERT INTO `itemstats` (`Stat_ID`, `Durability`, `Health`, `Damage`, `Strength`, `Speed`, `Mana`) VALUES
(301, 80, 30, 0, 2, 0, 0),
(302, 65, 0, 0, 0, 6, 5),
(303, 70, 0, 3, 0, 0, 40),
(304, 60, 0, 5, 4, 2, 0),
(305, 100, 45, 0, 5, -2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `move`
--

CREATE TABLE `move` (
  `Move_ID` int(11) NOT NULL,
  `Name` varchar(25) NOT NULL,
  `Cooldown` int(11) NOT NULL,
  `Effects` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `move`
--

INSERT INTO `move` (`Move_ID`, `Name`, `Cooldown`, `Effects`) VALUES
(1, 'Guard', 2, 401),
(2, 'Crescent Slash', 2, 402),
(3, 'Shieldbreaker', 3, 403),
(4, 'Piercing Shot', 2, 404),
(5, 'Pinning Arrow', 3, 405),
(6, 'Ember Burst', 2, 406),
(7, 'Frost Bind', 3, 407),
(8, 'Backstab', 2, 408),
(9, 'Shadow Rush', 3, 409),
(10, 'Seismic Slam', 3, 410),
(11, 'Iron Resolve', 4, 411);

-- --------------------------------------------------------

--
-- Table structure for table `usableweapons`
--

CREATE TABLE `usableweapons` (
  `CharacterClass` varchar(20) NOT NULL,
  `WeaponType` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usableweapons`
--

INSERT INTO `usableweapons` (`CharacterClass`, `WeaponType`) VALUES
('Archer', 'Bow'),
('Assassin', 'Dagger'),
('Mage', 'Staff'),
('Swordsman', 'Sword'),
('Tank', 'Hammer');

-- --------------------------------------------------------

--
-- Table structure for table `weapons`
--

CREATE TABLE `weapons` (
  `Artifact_ID` int(11) NOT NULL,
  `Name` varchar(30) NOT NULL,
  `Stats` int(11) NOT NULL,
  `Price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weapons`
--

INSERT INTO `weapons` (`Artifact_ID`, `Name`, `Stats`, `Price`) VALUES
(1, 'Iron Longsword', 101, 150),
(2, 'Dawnsteel Blade', 102, 650),
(3, 'Ashwood Bow', 103, 120),
(4, 'Gale Longbow', 104, 600),
(5, 'Apprentice Staff', 105, 140),
(6, 'Embercore Staff', 106, 700),
(7, 'Steel Daggers', 107, 130),
(8, 'Nightfang Daggers', 108, 680),
(9, 'Oak Warhammer', 109, 160),
(10, 'Granite Maul', 110, 720);

-- --------------------------------------------------------

--
-- Table structure for table `weaponstats`
--

CREATE TABLE `weaponstats` (
  `Stat_ID` int(11) NOT NULL,
  `Durability` int(11) NOT NULL,
  `Mana` int(11) NOT NULL,
  `Knockback` int(11) NOT NULL,
  `AttackSpeed` int(11) NOT NULL,
  `Damage` int(11) NOT NULL,
  `Parry` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weaponstats`
--

INSERT INTO `weaponstats` (`Stat_ID`, `Durability`, `Mana`, `Knockback`, `AttackSpeed`, `Damage`, `Parry`) VALUES
(101, 100, 0, 2, 10, 18, 12),
(102, 140, 0, 3, 12, 28, 18),
(103, 70, 0, 1, 12, 15, 0),
(104, 100, 0, 2, 14, 24, 0),
(105, 65, 5, 1, 8, 20, 3),
(106, 90, 8, 2, 9, 32, 5),
(107, 60, 0, 0, 18, 12, 5),
(108, 85, 0, 1, 22, 20, 8),
(109, 130, 0, 5, 5, 25, 10),
(110, 180, 0, 8, 4, 38, 15);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `armor`
--
ALTER TABLE `armor`
  ADD PRIMARY KEY (`Artifact_ID`),
  ADD KEY `armor_ibfk_1` (`Stats`);

--
-- Indexes for table `armorstats`
--
ALTER TABLE `armorstats`
  ADD PRIMARY KEY (`Stat_ID`);

--
-- Indexes for table `charactermoves`
--
ALTER TABLE `charactermoves`
  ADD PRIMARY KEY (`CharcterID`,`MoveID`),
  ADD KEY `charactermoves_ibfk_2` (`MoveID`);

--
-- Indexes for table `characters`
--
ALTER TABLE `characters`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `characters_ibfk_1` (`Stats`);

--
-- Indexes for table `characterstats`
--
ALTER TABLE `characterstats`
  ADD PRIMARY KEY (`Stat_ID`);

--
-- Indexes for table `compare`
--
ALTER TABLE `compare`
  ADD PRIMARY KEY (`Weak`,`Strong`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`Artifact_ID`),
  ADD KEY `items_ibfk_1` (`Stats`);

--
-- Indexes for table `itemstats`
--
ALTER TABLE `itemstats`
  ADD PRIMARY KEY (`Stat_ID`);

--
-- Indexes for table `move`
--
ALTER TABLE `move`
  ADD PRIMARY KEY (`Move_ID`),
  ADD KEY `move_ibfk_1` (`Effects`);

--
-- Indexes for table `usableweapons`
--
ALTER TABLE `usableweapons`
  ADD PRIMARY KEY (`CharacterClass`,`WeaponType`);

--
-- Indexes for table `weapons`
--
ALTER TABLE `weapons`
  ADD PRIMARY KEY (`Artifact_ID`),
  ADD KEY `wepons_ibfk_1` (`Stats`);

--
-- Indexes for table `weaponstats`
--
ALTER TABLE `weaponstats`
  ADD PRIMARY KEY (`Stat_ID`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `armor`
--
ALTER TABLE `armor`
  ADD CONSTRAINT `armor_ibfk_1` FOREIGN KEY (`Stats`) REFERENCES `armorstats` (`Stat_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `charactermoves`
--
ALTER TABLE `charactermoves`
  ADD CONSTRAINT `charactermoves_ibfk_1` FOREIGN KEY (`CharcterID`) REFERENCES `characters` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `charactermoves_ibfk_2` FOREIGN KEY (`MoveID`) REFERENCES `move` (`Move_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `characters`
--
ALTER TABLE `characters`
  ADD CONSTRAINT `characters_ibfk_1` FOREIGN KEY (`Stats`) REFERENCES `characterstats` (`Stat_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`Stats`) REFERENCES `itemstats` (`Stat_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `move`
--
ALTER TABLE `move`
  ADD CONSTRAINT `move_ibfk_1` FOREIGN KEY (`Effects`) REFERENCES `characterstats` (`Stat_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `weapons`
--
ALTER TABLE `weapons`
  ADD CONSTRAINT `weapons_ibfk_1` FOREIGN KEY (`Stats`) REFERENCES `weaponstats` (`Stat_ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
