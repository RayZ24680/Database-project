-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 09:03 AM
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
  `type` varchar(15) NOT NULL DEFAULT 'Armor',
  `Stats` int(11) NOT NULL,
  `Price` int(11) NOT NULL,
  `Image` varchar(50) NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `armor`
--

INSERT INTO `armor` (`Artifact_ID`, `Name`, `type`, `Stats`, `Price`, `Image`, `Description`) VALUES
(11, 'Dawnwarden Plate', 'Armor', 201, 400, '\"img\\artifact_011_dawnwarden_plate.png\"', 'Protective plate armor worn in the tradition of dawnwardens. It offers dependable defense and a small thorns effect, though its weight slows the wearer.'),
(12, 'Ranger Leather', 'Armor', 202, 280, '\"img\\artifact_012_ranger_leather.png\"', 'Supple leather armor suited to long patrols and rough trails. It provides moderate protection with only a slight movement penalty.'),
(13, 'Emberweave Robes', 'Armor', 203, 250, '\"img\\artifact_013_emberweave_robes.png\"', 'Light robes bearing an ember-inspired design, suited to a mage who values freedom of movement. They offer modest defense without slowing the wearer.'),
(14, 'Shadowhide Vest', 'Armor', 204, 300, '\"img\\artifact_014_shadowhide_vest.png\"', 'A light vest favored by those who fight from the shadows. It combines modest protection and a small thorns effect without a movement penalty.'),
(15, 'Stoneguard Bulwark', 'Armor', 205, 500, '\"img\\artifact_015_stoneguard_bulwark.png\"', 'Heavy armor built for defenders who stand their ground. Its high durability, strong defense, and thorns effect come at the cost of mobility.'),
(46, 'Lancers Scale', 'Armor', 206, 330, '\"img\\artifact_046_lancers_scale.png\"', 'Overlapping scale armor suited to a fighter who balances protection with movement. It offers moderate defense and a small thorns effect at a modest mobility cost.'),
(47, 'Dawnmender Vestments', 'Armor', 207, 260, '\"img\\artifact_047_dawnmender_vestments.png\"', 'Light vestments associated with battlefield healers. They offer modest protection while leaving the wearer\'s movement unrestricted.'),
(48, 'Briarhide Mail', 'Armor', 208, 420, '\"img\\artifact_048_briarhide_mail.png\"', 'Briar-inspired mail designed for fighters willing to endure close contact. Its strong thorns effect accompanies moderate defense and a noticeable movement penalty.'),
(49, 'Swiftwind Jerkin', 'Armor', 209, 350, '\"img\\artifact_049_swiftwind_jerkin.png\"', 'A light jerkin made for fighters who value an unrestricted stride. It provides useful defense without a movement penalty or thorns effect.'),
(50, 'Citadel Plate', 'Armor', 210, 800, '\"img\\artifact_050_citadel_plate.png\"', 'Fortress-like plate armor built for maximum protection. Its exceptional defense and durability are balanced by the heaviest movement penalty in this collection.');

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
(205, 220, 35, 5, 8),
(206, 135, 18, 1, 3),
(207, 80, 9, 0, 0),
(208, 140, 16, 8, 4),
(209, 100, 13, 0, 0),
(210, 260, 42, 4, 12);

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
(5, 11),
(6, 1),
(6, 2),
(6, 3),
(7, 1),
(7, 4),
(7, 5),
(8, 1),
(8, 6),
(8, 7),
(9, 1),
(9, 8),
(9, 9),
(10, 1),
(10, 10),
(10, 11),
(11, 1),
(11, 12),
(11, 13),
(12, 1),
(12, 12),
(12, 13),
(13, 1),
(13, 14),
(13, 15),
(14, 1),
(14, 14),
(14, 15);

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
(5, 'Borin Stoneguard', 'Tank', 'Hammer', 5, 'A durable tank that absorbs attacks and disrupts enemies.', 'img\\borin_01_standing.png'),
(6, 'Serena Brightsteel', 'Swordsman', 'Sword', 6, 'An agile duelist who sacrifices some armor for stronger, quicker sword strikes.', 'img/serena_01_standing.png'),
(7, 'Rowan Hawkeye', 'Archer', 'Bow', 7, 'A patient marksman with stronger shots and sturdier armor, but less speed than Lyra.', 'img/rowan_01_standing.png'),
(8, 'Orin Frostwhisper', 'Mage', 'Staff', 8, 'A careful frost mage who trades mobility for longer spell reach and modest protection.', 'img/orin_01_standing.png'),
(9, 'Vex Duskrunner', 'Assassin', 'Dagger', 9, 'A resilient infiltrator who trades a little burst damage and speed for survivability.', 'img/vex_01_standing.png'),
(10, 'Hilda Ironroot', 'Tank', 'Hammer', 10, 'A slow heavy defender with exceptional health and powerful hammer strikes.', 'img/hilda_01_standing.png'),
(11, 'Darius Longreach', 'Spearman', 'Spear', 11, 'A disciplined lancer who keeps melee attackers at spear reach and punishes reckless advances.', 'img/darius_01_standing.png'),
(12, 'Nessa Stormlance', 'Spearman', 'Spear', 12, 'A mobile lancer who favors fast thrusts and footwork over heavier protection.', 'img/nessa_01_standing.png'),
(13, 'Elara Dawnmend', 'Healer', 'Wand', 13, 'A support caster who restores health and steadies allies, with limited direct physical power.', 'img/elara_01_standing.png'),
(14, 'Tomas Lightwell', 'Healer', 'Wand', 14, 'A sturdy support caster who trades speed and mana capacity for greater resilience.', 'img/tomas_01_standing.png');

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
(6, 140, 26, 31, 45, 21, 1),
(7, 110, 18, 26, 50, 27, 8),
(8, 90, 14, 12, 140, 20, 8),
(9, 100, 16, 28, 60, 36, 1),
(10, 225, 42, 25, 25, 8, 1),
(11, 130, 22, 27, 45, 25, 3),
(12, 120, 20, 29, 50, 28, 3),
(13, 110, 18, 12, 160, 20, 5),
(14, 125, 20, 10, 145, 17, 5),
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
(411, 0, 18, 0, 0, -3, 0),
(412, -25, 0, 0, 0, 0, 0),
(413, -10, 0, 0, 0, -7, 0),
(414, 28, 0, 0, 0, 0, 0),
(415, 0, 12, 0, 0, 0, 0);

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
('Assassin', 'Spearman'),
('Assassin', 'Tank'),
('Healer', 'Swordsman'),
('Mage', 'Assassin'),
('Mage', 'Healer'),
('Spearman', 'Mage'),
('Swordsman', 'Mage'),
('Tank', 'Archer');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `Artifact_ID` int(11) NOT NULL,
  `Name` varchar(30) NOT NULL,
  `type` varchar(15) NOT NULL DEFAULT 'Item',
  `Stats` int(11) NOT NULL,
  `Price` int(11) NOT NULL,
  `Image` varchar(64) NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`Artifact_ID`, `Name`, `type`, `Stats`, `Price`, `Image`, `Description`) VALUES
(16, 'Ruby Heart Pendant', 'Item', 301, 220, '\"img\\artifact_016_ruby_heart_pendant.png\"', 'A ruby pendant associated with courage and endurance. It increases health and adds a small amount of strength for a wearer preparing for a difficult fight.'),
(17, 'Windrunner Charm', 'Item', 302, 240, '\"img\\artifact_017_windrunner_charm.png\"', 'A charm carried by travelers who prize a swift stride. It increases speed and provides a small boost to mana.'),
(18, 'Sapphire Focus', 'Item', 303, 260, '\"img\\artifact_018_sapphire_focus.png\"', 'A sapphire focus favored by spellcasters seeking a deeper reserve of power. It provides a substantial mana boost and a modest increase to damage.'),
(19, 'Fang Signet', 'Item', 304, 280, '\"img\\artifact_019_fang_signet.png\"', 'A fang-marked signet for an aggressive fighter. It increases damage, strength, and speed, supporting a fast offensive approach.'),
(20, 'Giant\'s Resolve', 'Item', 305, 300, '\"img\\artifact_020_giant_s_resolve.png\"', 'A weighty charm symbolizing a giant\'s unyielding resolve. It grants health and strength while slightly reducing speed.'),
(51, 'Amber Vitality Brooch', 'Item', 306, 180, '\"img\\artifact_051_amber_vitality_brooch.png\"', 'An amber brooch associated with quiet resilience. It adds health and a small reserve of mana without changing the wearer\'s speed.'),
(52, 'Moonwell Locket', 'Item', 307, 300, '\"img\\artifact_052_moonwell_locket.png\"', 'A moonwell-themed locket carried by those who prepare for long battles. It increases mana substantially and provides a modest health bonus.'),
(53, 'Falcon Feather Charm', 'Item', 308, 240, '\"img\\artifact_053_falcon_feather_charm.png\"', 'A feather charm inspired by a falcon\'s quick movement. It increases speed and adds a small amount of damage.'),
(54, 'Iron Grip Ring', 'Item', 309, 250, '\"img\\artifact_054_iron_grip_ring.png\"', 'A sturdy ring symbolizing a firm, unwavering grip. Its main benefit is increased strength, accompanied by a small damage bonus.'),
(55, 'Emberstone Pendant', 'Item', 310, 320, '\"img\\artifact_055_emberstone_pendant.png\"', 'An emberstone pendant for a wearer who favors offense. It increases damage and adds mana.'),
(56, 'Oakheart Talisman', 'Item', 311, 330, '\"img\\artifact_056_oakheart_talisman.png\"', 'An oakheart talisman associated with endurance and grounded strength. It grants a large health bonus and some strength while slightly reducing speed.'),
(57, 'Quickstep Anklet', 'Item', 312, 280, '\"img\\artifact_057_quickstep_anklet.png\"', 'A light anklet made for a swift-footed adventurer. It concentrates its benefit entirely on speed, leaving other combat attributes unchanged.'),
(58, 'Sages Crystal', 'Item', 313, 380, '\"img\\artifact_058_sages_crystal.png\"', 'A crystal associated with the study and patience of sages. It grants a large mana reserve and a little extra damage at a slight cost to speed.'),
(59, 'Duelists Crest', 'Item', 314, 300, '\"img\\artifact_059_duelists_crest.png\"', 'A crest worn as a symbol of disciplined dueling. Small bonuses to health, damage, strength, and speed support a balanced fighting style.'),
(60, 'Lancers Knot', 'Item', 315, 270, '\"img\\artifact_060_lancers_knot.png\"', 'A knotted keepsake associated with steadfast lancers. It adds health, strength, and a little damage without affecting speed.'),
(61, 'Mercy Pearl', 'Item', 316, 350, '\"img\\artifact_061_mercy_pearl.png\"', 'A pearl associated with compassion and perseverance. It increases health and mana, with a small speed bonus to support an active battlefield role.'),
(62, 'Obsidian Fang', 'Item', 317, 390, '\"img\\artifact_062_obsidian_fang.png\"', 'An obsidian fang for a fighter willing to sacrifice resilience for offense. It increases damage, strength, and speed while reducing health.'),
(63, 'Stoneheart Idol', 'Item', 318, 420, '\"img\\artifact_063_stoneheart_idol.png\"', 'A durable idol symbolizing an immovable heart. It provides a large health bonus and added strength, balanced by a substantial reduction in speed.'),
(64, 'Twilight Compass', 'Item', 319, 310, '\"img\\artifact_064_twilight_compass.png\"', 'A twilight-themed compass carried by restless adventurers. Its bonuses to speed, mana, and damage support a versatile approach to combat.'),
(65, 'Phoenix Seal', 'Item', 320, 600, '\"img\\artifact_065_phoenix_seal.png\"', 'A seal bearing the symbolism of a phoenix. It provides balanced bonuses to health, damage, strength, speed, and mana.');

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
(305, 100, 45, 0, 5, -2, 0),
(306, 70, 20, 0, 0, 0, 5),
(307, 75, 10, 0, 0, 0, 35),
(308, 55, 0, 2, 0, 5, 0),
(309, 90, 0, 1, 6, 0, 0),
(310, 65, 0, 7, 0, 0, 10),
(311, 110, 40, 0, 2, -1, 0),
(312, 60, 0, 0, 0, 8, 0),
(313, 70, 0, 2, 0, -1, 55),
(314, 80, 10, 3, 3, 2, 0),
(315, 85, 15, 2, 4, 0, 0),
(316, 75, 25, 0, 0, 1, 25),
(317, 60, -10, 8, 5, 1, 0),
(318, 130, 60, 0, 4, -4, 0),
(319, 80, 0, 3, 0, 4, 15),
(320, 100, 35, 4, 2, 2, 25);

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
(11, 'Iron Resolve', 4, 411),
(12, 'Lunging Thrust', 2, 412),
(13, 'Sweeping Trip', 3, 413),
(14, 'Restoring Light', 2, 414),
(15, 'Sanctuary', 3, 415);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `Review_ID` int(11) NOT NULL,
  `Author_Name` varchar(50) NOT NULL,
  `Rating` tinyint(1) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Comment` text NOT NULL,
  `Target_Type` enum('General','Hero','Weapon','Armor','Item') NOT NULL DEFAULT 'General',
  `Target_ID` int(11) DEFAULT NULL,
  `Created_At` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`Review_ID`, `Author_Name`, `Rating`, `Title`, `Comment`, `Target_Type`, `Target_ID`, `Created_At`) VALUES
(1, 'User34553', 4, 'Excellent  RPG Game', 'Love the Design!!!', 'General', NULL, '2026-12-10 09:33:29'),
(2, 'Larper235', 1, 'BAAAAAD', 'I\'d rather play tic-tac-toe than whatever this is. ☹️', 'General', NULL, '2026-12-10 09:35:05'),
(3, 'Gamer6767', 3, 'Good but needs something more', 'The game has an amazing design and gameplay is smooooooth however i believe  they need to add more character classes to it.', 'General', NULL, '2026-12-10 09:37:37'),
(4, 'Ραυζαηινφ23', 5, 'Τηισ ισ σοο γοοδ', 'Τηισ γαμε σο φθψκινγ γοοδ Ι ψοθλδ πλαυ αλλ μυ λιφε ανδ ςοθλδν\'τ γετ βορεδ οφ ητισ σηιτ ρεαλλυ γοοδ στθφφ τηισ ισ.!!!', 'General', NULL, '2026-12-10 09:39:58'),
(5, 'vndks', 4, 'xss', 'csdkcsjak', 'General', NULL, '2026-12-10 18:43:01');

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
('Healer', 'Wand'),
('Mage', 'Staff'),
('Spearman', 'Spear'),
('Swordsman', 'Sword'),
('Tank', 'Hammer');

-- --------------------------------------------------------

--
-- Table structure for table `weapons`
--

CREATE TABLE `weapons` (
  `Artifact_ID` int(11) NOT NULL,
  `Name` varchar(30) NOT NULL,
  `type` varchar(15) NOT NULL DEFAULT 'Weapon',
  `Stats` int(11) NOT NULL,
  `Price` int(11) NOT NULL,
  `Image` varchar(64) NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weapons`
--

INSERT INTO `weapons` (`Artifact_ID`, `Name`, `type`, `Stats`, `Price`, `Image`, `Description`) VALUES
(1, 'Iron Longsword', 'Sword', 101, 150, '\"img\\artifact_001_iron_longsword.png\"', 'A dependable iron sword carried by guards and traveling swordsmen. Its balanced damage, speed, and parrying ability make it a practical all-purpose blade.'),
(2, 'Dawnsteel Blade', 'Sword', 102, 650, '\"img\\artifact_002_dawnsteel_blade.png\"', 'A finely forged sword named for the light of dawn. Stronger and more durable than an ordinary iron longsword, it supports swift attacks and confident parries.'),
(3, 'Ashwood Bow', 'Bow', 103, 120, '\"img\\artifact_003_ashwood_bow.png\"', 'A simple ashwood bow favored by archers beginning their journeys. It offers a steady balance of firing speed and damage without the weight of heavier weapons.'),
(4, 'Gale Longbow', 'Bow', 104, 600, '\"img\\artifact_004_gale_longbow.png\"', 'A longbow crafted for archers who favor a brisk, powerful attack. Its improved damage and firing speed make it a reliable step up from a basic bow.'),
(5, 'Apprentice Staff', 'Staff', 105, 140, '\"img\\artifact_005_apprentice_staff.png\"', 'A modest staff used by students taking their first steps into battle magic. It provides a practical balance of magical power and manageable handling.'),
(6, 'Embercore Staff', 'Staff', 106, 700, '\"img\\artifact_006_embercore_staff.png\"', 'A battle staff built around an ember-themed core. Its stronger damage and sturdier construction suit mages ready to move beyond apprentice equipment.'),
(7, 'Steel Daggers', 'Dagger', 107, 130, '\"img\\artifact_007_steel_daggers.png\"', 'A pair of straightforward steel daggers made for quick close-quarters attacks. Their rapid attack speed rewards an assassin who keeps the pressure on.'),
(8, 'Nightfang Daggers', 'Dagger', 108, 680, '\"img\\artifact_008_nightfang_daggers.png\"', 'A pair of fang-inspired daggers associated with nightbound hunters. They improve on ordinary steel daggers with faster attacks, stronger damage, and better durability.'),
(9, 'Oak Warhammer', 'Hammer', 109, 160, '\"img\\artifact_009_oak_warhammer.png\"', 'A sturdy oak warhammer built to drive enemies back with heavy blows. Its slow attack speed is balanced by solid damage and forceful knockback.'),
(10, 'Granite Maul', 'Hammer', 110, 720, '\"img\\artifact_010_granite_maul.png\"', 'A massive maul named for the stubborn strength of granite. It delivers punishing blows and strong knockback, trading quick attacks for weight and durability.'),
(21, 'Recruit Saber', 'Sword', 111, 60, '\"img\\artifact_021_recruit_saber.png\"', 'A serviceable saber issued to recruits learning the rhythm of swordplay. Its light, responsive handling favors quick attacks over heavy damage.'),
(22, 'Silver Bastion', 'Sword', 112, 350, '\"img\\artifact_022_silver_bastion.png\"', 'A defensive sword built for a patient fighter. Its exceptional parrying ability favors controlled exchanges, with slower attacks than more aggressive blades.'),
(23, 'Royal Greatblade', 'Sword', 113, 900, '\"img\\artifact_023_royal_greatblade.png\"', 'An imposing greatblade associated with royal champions. High damage and forceful knockback make each swing count, though its attacks are relatively slow.'),
(24, 'Willow Shortbow', 'Bow', 114, 55, '\"img\\artifact_024_willow_shortbow.png\"', 'A light willow bow made for quick shots. It trades damage and durability for a faster attack rhythm.'),
(25, 'Hunters Recurve', 'Bow', 115, 320, '\"img\\artifact_025_hunters_recurve.png\"', 'A practical recurve bow favored by hunters on long expeditions. Its balanced damage, speed, and durability suit an archer seeking dependable performance.'),
(26, 'Stormstring Bow', 'Bow', 116, 880, '\"img\\artifact_026_stormstring_bow.png\"', 'A powerful bow named for the tension of a gathering storm. It favors heavy shots and greater knockback over the rapid pace of lighter bows.'),
(27, 'Willow Sparkstaff', 'Staff', 117, 65, '\"img\\artifact_027_willow_sparkstaff.png\"', 'A humble willow staff for a novice mage developing control. Its relatively quick attacks come with modest damage and limited durability.'),
(28, 'Frostglass Staff', 'Staff', 118, 380, '\"img\\artifact_028_frostglass_staff.png\"', 'An elegant staff with a frostglass theme. It offers stronger damage than a beginner\'s staff while keeping a measured attack pace.'),
(29, 'Archmage Scepter', 'Staff', 119, 950, '\"img\\artifact_029_archmage_scepter.png\"', 'A prestigious scepter suited to an accomplished mage. Its high damage and sturdy construction reward deliberate attacks rather than rapid casting.'),
(30, 'Copper Knives', 'Dagger', 120, 50, '\"img\\artifact_030_copper_knives.png\"', 'A simple pair of copper knives for an aspiring assassin. They strike quickly but offer limited damage, durability, and parrying ability.'),
(31, 'Dusksteel Blades', 'Dagger', 121, 330, '\"img\\artifact_031_dusksteel_blades.png\"', 'A pair of dusksteel blades balanced for both attacking and deflecting blows. Their strong parrying ability gives an assassin a more measured alternative to purely offensive daggers.'),
(32, 'Phantom Fangs', 'Dagger', 122, 900, '\"img\\artifact_032_phantom_fangs.png\"', 'A pair of sleek daggers named for a phantom\'s fleeting presence. Exceptional attack speed and strong damage make them suited to relentless close-range pressure.'),
(33, 'Militia Mallet', 'Hammer', 123, 70, '\"img\\artifact_033_militia_mallet.png\"', 'A straightforward mallet carried by militia defenders. It swings faster than heavier hammers while delivering modest damage and knockback.'),
(34, 'Ironroot Crusher', 'Hammer', 124, 370, '\"img\\artifact_034_ironroot_crusher.png\"', 'A rugged hammer named for the strength of ancient roots. Its heavy blows provide substantial damage and knockback with a deliberate attack rhythm.'),
(35, 'Titan Breaker', 'Hammer', 125, 980, '\"img\\artifact_035_titan_breaker.png\"', 'An enormous hammer built for overwhelming force. Exceptional durability, damage, and knockback are balanced by its very slow attack speed.'),
(36, 'Ashwood Spear', 'Spear', 126, 65, '\"img\\artifact_036_ashwood_spear.png\"', 'A straightforward ashwood spear for a beginning spearman. It combines responsive attacks with modest damage and practical parrying ability.'),
(37, 'Iron Pike', 'Spear', 127, 160, '\"img\\artifact_037_iron_pike.png\"', 'A sturdy pike built for disciplined defensive fighting. It improves damage, durability, and parrying ability over a basic ashwood spear.'),
(38, 'Stormlance', 'Spear', 128, 380, '\"img\\artifact_038_stormlance.png\"', 'A balanced lance named for the rush of a storm. Its combination of speed, damage, and parrying ability suits an active, versatile spearman.'),
(39, 'Sentinel Glaive', 'Spear', 129, 680, '\"img\\artifact_039_sentinel_glaive.png\"', 'A dependable glaive associated with vigilant sentinels. Strong parrying ability and solid damage help its wielder hold their ground in close combat.'),
(40, 'Skyreach Halberd', 'Spear', 130, 950, '\"img\\artifact_040_skyreach_halberd.png\"', 'A commanding halberd made for powerful, deliberate strikes. High damage and knockback come with a slower attack pace than lighter polearms.'),
(41, 'Novice Willow Wand', 'Staff', 131, 60, '\"img\\artifact_041_novice_willow_wand.png\"', 'A simple willow wand for a healer learning to defend themselves. It favors quick, light attacks and offers little protection in a direct clash.'),
(42, 'Dawnmend Wand', 'Staff', 132, 150, '\"img\\artifact_042_dawnmend_wand.png\"', 'A wand associated with the patient work of dawnmenders. Its quick attack rhythm and modest damage give a healer a light defensive weapon.'),
(43, 'Sunstone Rod', 'Staff', 133, 340, '\"img\\artifact_043_sunstone_rod.png\"', 'A sunstone-themed rod carried by healers who want a balanced offensive option. It combines moderate damage with responsive handling.'),
(44, 'Sanctuary Wand', 'Staff', 134, 620, '\"img\\artifact_044_sanctuary_wand.png\"', 'A sturdy wand associated with sanctuary keepers. It provides stronger damage and durability than lighter wands, with a more measured attack pace.'),
(45, 'Aurora Scepter', 'Staff', 135, 900, '\"img\\artifact_045_aurora_scepter.png\"', 'An ornate scepter inspired by the shifting colors of the aurora. Its substantial damage and durable construction favor a healer seeking a stronger offensive weapon.');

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
(110, 180, 0, 8, 4, 38, 15),
(111, 80, 0, 1, 11, 12, 8),
(112, 130, 0, 2, 9, 20, 25),
(113, 160, 0, 5, 7, 36, 12),
(114, 55, 0, 0, 15, 10, 0),
(115, 90, 0, 1, 13, 20, 0),
(116, 110, 0, 3, 11, 34, 0),
(117, 55, 3, 0, 9, 12, 2),
(118, 85, 6, 2, 8, 26, 4),
(119, 110, 10, 3, 7, 40, 6),
(120, 45, 0, 0, 19, 8, 3),
(121, 75, 0, 1, 20, 16, 10),
(122, 95, 0, 1, 24, 25, 8),
(123, 100, 0, 3, 6, 17, 7),
(124, 150, 0, 6, 5, 31, 12),
(125, 210, 0, 10, 3, 48, 18),
(126, 75, 0, 2, 11, 13, 8),
(127, 100, 0, 3, 10, 19, 12),
(128, 125, 0, 4, 12, 25, 14),
(129, 150, 0, 5, 10, 32, 20),
(130, 175, 0, 6, 9, 39, 18),
(131, 50, 2, 0, 12, 7, 0),
(132, 65, 3, 0, 13, 11, 1),
(133, 80, 4, 1, 12, 16, 2),
(134, 95, 5, 1, 11, 21, 3),
(135, 110, 6, 2, 10, 27, 4);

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
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`Review_ID`),
  ADD KEY `idx_rating_created` (`Rating`,`Created_At`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `Review_ID` int(11) NOT NULL AUTO_INCREMENT;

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
