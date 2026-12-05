-- Expansion only. Import once AFTER the supplied init.sql into realmofheroes.
-- No DROP, DELETE or replacement of existing rows. Stop on any error and ROLLBACK.
-- This is not a full database dump. Do not import full_snapshot.json as additions.
SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO `characterstats` (`Stat_ID`, `Health`, `Defense`, `Strength`, `Mana`, `Speed`, `range`) VALUES
(6, 140, 26, 31, 45, 21, 1),
(7, 110, 18, 26, 50, 27, 8),
(8, 90, 14, 12, 140, 20, 8),
(9, 100, 16, 28, 60, 36, 1),
(10, 225, 42, 25, 25, 8, 1),
(11, 130, 22, 27, 45, 25, 3),
(12, 120, 20, 29, 50, 28, 3),
(13, 110, 18, 12, 160, 20, 5),
(14, 125, 20, 10, 145, 17, 5),
(412, -25, 0, 0, 0, 0, 0),
(413, -10, 0, 0, 0, -7, 0),
(414, 28, 0, 0, 0, 0, 0),
(415, 0, 12, 0, 0, 0, 0);

INSERT INTO `armorstats` (`Stat_ID`, `Durability`, `Defense`, `Thorns`, `ImpairMovement`) VALUES
(206, 135, 18, 1, 3),
(207, 80, 9, 0, 0),
(208, 140, 16, 8, 4),
(209, 100, 13, 0, 0),
(210, 260, 42, 4, 12);

INSERT INTO `itemstats` (`Stat_ID`, `Durability`, `Health`, `Damage`, `Strength`, `Speed`, `Mana`) VALUES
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

INSERT INTO `weaponstats` (`Stat_ID`, `Durability`, `Mana`, `Knockback`, `AttackSpeed`, `Damage`, `Parry`) VALUES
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

INSERT INTO `characters` (`ID`, `Name`, `Class`, `WeaponType`, `Stats`, `Description`, `Image`) VALUES
(6, 'Serena Brightsteel', 'Swordsman', 'Sword', 6, 'An agile duelist who sacrifices some armor for stronger, quicker sword strikes.', 'img/serena_01_standing.png'),
(7, 'Rowan Hawkeye', 'Archer', 'Bow', 7, 'A patient marksman with stronger shots and sturdier armor, but less speed than Lyra.', 'img/rowan_01_standing.png'),
(8, 'Orin Frostwhisper', 'Mage', 'Staff', 8, 'A careful frost mage who trades mobility for longer spell reach and modest protection.', 'img/orin_01_standing.png'),
(9, 'Vex Duskrunner', 'Assassin', 'Dagger', 9, 'A resilient infiltrator who trades a little burst damage and speed for survivability.', 'img/vex_01_standing.png'),
(10, 'Hilda Ironroot', 'Tank', 'Hammer', 10, 'A slow heavy defender with exceptional health and powerful hammer strikes.', 'img/hilda_01_standing.png'),
(11, 'Darius Longreach', 'Spearman', 'Spear', 11, 'A disciplined lancer who keeps melee attackers at spear reach and punishes reckless advances.', 'img/darius_01_standing.png'),
(12, 'Nessa Stormlance', 'Spearman', 'Spear', 12, 'A mobile lancer who favors fast thrusts and footwork over heavier protection.', 'img/nessa_01_standing.png'),
(13, 'Elara Dawnmend', 'Healer', 'Wand', 13, 'A support caster who restores health and steadies allies, with limited direct physical power.', 'img/elara_01_standing.png'),
(14, 'Tomas Lightwell', 'Healer', 'Wand', 14, 'A sturdy support caster who trades speed and mana capacity for greater resilience.', 'img/tomas_01_standing.png');

INSERT INTO `move` (`Move_ID`, `Name`, `Cooldown`, `Effects`) VALUES
(12, 'Lunging Thrust', 2, 412),
(13, 'Sweeping Trip', 3, 413),
(14, 'Restoring Light', 2, 414),
(15, 'Sanctuary', 3, 415);

INSERT INTO `armor` (`Artifact_ID`, `Name`, `Stats`, `Price`) VALUES
(46, 'Lancers Scale', 206, 330),
(47, 'Dawnmender Vestments', 207, 260),
(48, 'Briarhide Mail', 208, 420),
(49, 'Swiftwind Jerkin', 209, 350),
(50, 'Citadel Plate', 210, 800);

INSERT INTO `items` (`Artifact_ID`, `Name`, `Stats`, `Price`) VALUES
(51, 'Amber Vitality Brooch', 306, 180),
(52, 'Moonwell Locket', 307, 300),
(53, 'Falcon Feather Charm', 308, 240),
(54, 'Iron Grip Ring', 309, 250),
(55, 'Emberstone Pendant', 310, 320),
(56, 'Oakheart Talisman', 311, 330),
(57, 'Quickstep Anklet', 312, 280),
(58, 'Sages Crystal', 313, 380),
(59, 'Duelists Crest', 314, 300),
(60, 'Lancers Knot', 315, 270),
(61, 'Mercy Pearl', 316, 350),
(62, 'Obsidian Fang', 317, 390),
(63, 'Stoneheart Idol', 318, 420),
(64, 'Twilight Compass', 319, 310),
(65, 'Phoenix Seal', 320, 600);

INSERT INTO `weapons` (`Artifact_ID`, `Name`, `Stats`, `Price`) VALUES
(21, 'Recruit Saber', 111, 60),
(22, 'Silver Bastion', 112, 350),
(23, 'Royal Greatblade', 113, 900),
(24, 'Willow Shortbow', 114, 55),
(25, 'Hunters Recurve', 115, 320),
(26, 'Stormstring Bow', 116, 880),
(27, 'Willow Sparkstaff', 117, 65),
(28, 'Frostglass Staff', 118, 380),
(29, 'Archmage Scepter', 119, 950),
(30, 'Copper Knives', 120, 50),
(31, 'Dusksteel Blades', 121, 330),
(32, 'Phantom Fangs', 122, 900),
(33, 'Militia Mallet', 123, 70),
(34, 'Ironroot Crusher', 124, 370),
(35, 'Titan Breaker', 125, 980),
(36, 'Ashwood Spear', 126, 65),
(37, 'Iron Pike', 127, 160),
(38, 'Stormlance', 128, 380),
(39, 'Sentinel Glaive', 129, 680),
(40, 'Skyreach Halberd', 130, 950),
(41, 'Novice Willow Wand', 131, 60),
(42, 'Dawnmend Wand', 132, 150),
(43, 'Sunstone Rod', 133, 340),
(44, 'Sanctuary Wand', 134, 620),
(45, 'Aurora Scepter', 135, 900);

INSERT INTO `usableweapons` (`CharacterClass`, `WeaponType`) VALUES
('Spearman', 'Spear'),
('Healer', 'Wand');

INSERT INTO `compare` (`Weak`, `Strong`) VALUES
('Assassin', 'Spearman'),
('Spearman', 'Mage'),
('Mage', 'Healer'),
('Healer', 'Swordsman');

INSERT INTO `charactermoves` (`CharcterID`, `MoveID`) VALUES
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

COMMIT;
