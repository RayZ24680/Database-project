<?php
/**
 * Export to PHP Array plugin for PHPMyAdmin
 * @version 5.2.1
 */

/**
 * Database `realmofheroes`
 */

/* `realmofheroes`.`armor` */
$armor = array(
  array('Artifact_ID' => '11','Name' => 'Dawnwarden Plate','Stats' => '201','Price' => '400'),
  array('Artifact_ID' => '12','Name' => 'Ranger Leather','Stats' => '202','Price' => '280'),
  array('Artifact_ID' => '13','Name' => 'Emberweave Robes','Stats' => '203','Price' => '250'),
  array('Artifact_ID' => '14','Name' => 'Shadowhide Vest','Stats' => '204','Price' => '300'),
  array('Artifact_ID' => '15','Name' => 'Stoneguard Bulwark','Stats' => '205','Price' => '500')
);

/* `realmofheroes`.`armorstats` */
$armorstats = array(
  array('Stat_ID' => '201','Durability' => '160','Defense' => '22','Thorns' => '2','ImpairMovement' => '5'),
  array('Stat_ID' => '202','Durability' => '100','Defense' => '12','Thorns' => '0','ImpairMovement' => '1'),
  array('Stat_ID' => '203','Durability' => '70','Defense' => '7','Thorns' => '0','ImpairMovement' => '0'),
  array('Stat_ID' => '204','Durability' => '90','Defense' => '10','Thorns' => '1','ImpairMovement' => '0'),
  array('Stat_ID' => '205','Durability' => '220','Defense' => '35','Thorns' => '5','ImpairMovement' => '8')
);

/* `realmofheroes`.`charactermoves` */
$charactermoves = array(
  array('CharcterID' => '1','MoveID' => '1'),
  array('CharcterID' => '1','MoveID' => '2'),
  array('CharcterID' => '1','MoveID' => '3'),
  array('CharcterID' => '2','MoveID' => '1'),
  array('CharcterID' => '2','MoveID' => '4'),
  array('CharcterID' => '2','MoveID' => '5'),
  array('CharcterID' => '3','MoveID' => '1'),
  array('CharcterID' => '3','MoveID' => '6'),
  array('CharcterID' => '3','MoveID' => '7'),
  array('CharcterID' => '4','MoveID' => '1'),
  array('CharcterID' => '4','MoveID' => '8'),
  array('CharcterID' => '4','MoveID' => '9'),
  array('CharcterID' => '5','MoveID' => '1'),
  array('CharcterID' => '5','MoveID' => '10'),
  array('CharcterID' => '5','MoveID' => '11')
);

/* `realmofheroes`.`characters` */
$characters = array(
  array('ID' => '1','Name' => 'Aldric Dawn','Class' => 'Swordsman','WeaponType' => 'Sword','Stats' => '1'),
  array('ID' => '2','Name' => 'Lyra Windsh','Class' => 'Archer','WeaponType' => 'Bow','Stats' => '2'),
  array('ID' => '3','Name' => 'Mira Emberv','Class' => 'Mage','WeaponType' => 'Staff','Stats' => '3'),
  array('ID' => '4','Name' => 'Kael Nights','Class' => 'Assassin','WeaponType' => 'Dagger','Stats' => '4'),
  array('ID' => '5','Name' => 'Borin Stone','Class' => 'Tank','WeaponType' => 'Hammer','Stats' => '5')
);

/* `realmofheroes`.`characterstats` */
$characterstats = array(
  array('Stat_ID' => '1','Health' => '150','Defense' => '30','Strength' => '28','Mana' => '40','Speed' => '18','range' => '1'),
  array('Stat_ID' => '2','Health' => '100','Defense' => '16','Strength' => '24','Mana' => '60','Speed' => '30','range' => '8'),
  array('Stat_ID' => '3','Health' => '85','Defense' => '12','Strength' => '14','Mana' => '150','Speed' => '22','range' => '7'),
  array('Stat_ID' => '4','Health' => '95','Defense' => '14','Strength' => '30','Mana' => '65','Speed' => '38','range' => '1'),
  array('Stat_ID' => '5','Health' => '210','Defense' => '45','Strength' => '22','Mana' => '30','Speed' => '10','range' => '1'),
  array('Stat_ID' => '401','Health' => '0','Defense' => '10','Strength' => '0','Mana' => '0','Speed' => '0','range' => '0'),
  array('Stat_ID' => '402','Health' => '-24','Defense' => '0','Strength' => '0','Mana' => '0','Speed' => '0','range' => '0'),
  array('Stat_ID' => '403','Health' => '-12','Defense' => '-8','Strength' => '0','Mana' => '0','Speed' => '0','range' => '0'),
  array('Stat_ID' => '404','Health' => '-26','Defense' => '0','Strength' => '0','Mana' => '0','Speed' => '0','range' => '0'),
  array('Stat_ID' => '405','Health' => '-10','Defense' => '0','Strength' => '0','Mana' => '0','Speed' => '-6','range' => '0'),
  array('Stat_ID' => '406','Health' => '-30','Defense' => '0','Strength' => '0','Mana' => '0','Speed' => '0','range' => '0'),
  array('Stat_ID' => '407','Health' => '-12','Defense' => '0','Strength' => '0','Mana' => '0','Speed' => '-8','range' => '0'),
  array('Stat_ID' => '408','Health' => '-28','Defense' => '0','Strength' => '0','Mana' => '0','Speed' => '0','range' => '0'),
  array('Stat_ID' => '409','Health' => '0','Defense' => '0','Strength' => '6','Mana' => '0','Speed' => '8','range' => '0'),
  array('Stat_ID' => '410','Health' => '-20','Defense' => '0','Strength' => '0','Mana' => '0','Speed' => '-4','range' => '0'),
  array('Stat_ID' => '411','Health' => '0','Defense' => '18','Strength' => '0','Mana' => '0','Speed' => '-3','range' => '0')
);

/* `realmofheroes`.`compare` */
$compare = array(
  array('Weak' => 'Archer','Strong' => 'Swordsman'),
  array('Weak' => 'Assassin','Strong' => 'Tank'),
  array('Weak' => 'Mage','Strong' => 'Assassin'),
  array('Weak' => 'Swordsman','Strong' => 'Mage'),
  array('Weak' => 'Tank','Strong' => 'Archer')
);

/* `realmofheroes`.`items` */
$items = array(
  array('Artifact_ID' => '16','Name' => 'Ruby Heart Pendant','Stats' => '301','Price' => '220'),
  array('Artifact_ID' => '17','Name' => 'Windrunner Charm','Stats' => '302','Price' => '240'),
  array('Artifact_ID' => '18','Name' => 'Sapphire Focus','Stats' => '303','Price' => '260'),
  array('Artifact_ID' => '19','Name' => 'Fang Signet','Stats' => '304','Price' => '280'),
  array('Artifact_ID' => '20','Name' => 'Giant\'s Resolve','Stats' => '305','Price' => '300')
);

/* `realmofheroes`.`itemstats` */
$itemstats = array(
  array('Stat_ID' => '301','Durability' => '80','Health' => '30','Damage' => '0','Strength' => '2','Speed' => '0','Mana' => '0'),
  array('Stat_ID' => '302','Durability' => '65','Health' => '0','Damage' => '0','Strength' => '0','Speed' => '6','Mana' => '5'),
  array('Stat_ID' => '303','Durability' => '70','Health' => '0','Damage' => '3','Strength' => '0','Speed' => '0','Mana' => '40'),
  array('Stat_ID' => '304','Durability' => '60','Health' => '0','Damage' => '5','Strength' => '4','Speed' => '2','Mana' => '0'),
  array('Stat_ID' => '305','Durability' => '100','Health' => '45','Damage' => '0','Strength' => '5','Speed' => '-2','Mana' => '0')
);

/* `realmofheroes`.`move` */
$move = array(
  array('Move_ID' => '1','Name' => 'Guard','Cooldown' => '2','Effects' => '401'),
  array('Move_ID' => '2','Name' => 'Crescent Slash','Cooldown' => '2','Effects' => '402'),
  array('Move_ID' => '3','Name' => 'Shieldbreaker','Cooldown' => '3','Effects' => '403'),
  array('Move_ID' => '4','Name' => 'Piercing Shot','Cooldown' => '2','Effects' => '404'),
  array('Move_ID' => '5','Name' => 'Pinning Arrow','Cooldown' => '3','Effects' => '405'),
  array('Move_ID' => '6','Name' => 'Ember Burst','Cooldown' => '2','Effects' => '406'),
  array('Move_ID' => '7','Name' => 'Frost Bind','Cooldown' => '3','Effects' => '407'),
  array('Move_ID' => '8','Name' => 'Backstab','Cooldown' => '2','Effects' => '408'),
  array('Move_ID' => '9','Name' => 'Shadow Rush','Cooldown' => '3','Effects' => '409'),
  array('Move_ID' => '10','Name' => 'Seismic Slam','Cooldown' => '3','Effects' => '410'),
  array('Move_ID' => '11','Name' => 'Iron Resolve','Cooldown' => '4','Effects' => '411')
);

/* `realmofheroes`.`usableweapons` */
$usableweapons = array(
  array('CharacterClass' => 'Archer','WeaponType' => 'Bow'),
  array('CharacterClass' => 'Assassin','WeaponType' => 'Dagger'),
  array('CharacterClass' => 'Mage','WeaponType' => 'Staff'),
  array('CharacterClass' => 'Swordsman','WeaponType' => 'Sword'),
  array('CharacterClass' => 'Tank','WeaponType' => 'Hammer')
);

/* `realmofheroes`.`weaponstats` */
$weaponstats = array(
  array('Stat_ID' => '101','Durability' => '100','Mana' => '0','Knockback' => '2','AttackSpeed' => '10','Damage' => '18','Parry' => '12'),
  array('Stat_ID' => '102','Durability' => '140','Mana' => '0','Knockback' => '3','AttackSpeed' => '12','Damage' => '28','Parry' => '18'),
  array('Stat_ID' => '103','Durability' => '70','Mana' => '0','Knockback' => '1','AttackSpeed' => '12','Damage' => '15','Parry' => '0'),
  array('Stat_ID' => '104','Durability' => '100','Mana' => '0','Knockback' => '2','AttackSpeed' => '14','Damage' => '24','Parry' => '0'),
  array('Stat_ID' => '105','Durability' => '65','Mana' => '5','Knockback' => '1','AttackSpeed' => '8','Damage' => '20','Parry' => '3'),
  array('Stat_ID' => '106','Durability' => '90','Mana' => '8','Knockback' => '2','AttackSpeed' => '9','Damage' => '32','Parry' => '5'),
  array('Stat_ID' => '107','Durability' => '60','Mana' => '0','Knockback' => '0','AttackSpeed' => '18','Damage' => '12','Parry' => '5'),
  array('Stat_ID' => '108','Durability' => '85','Mana' => '0','Knockback' => '1','AttackSpeed' => '22','Damage' => '20','Parry' => '8'),
  array('Stat_ID' => '109','Durability' => '130','Mana' => '0','Knockback' => '5','AttackSpeed' => '5','Damage' => '25','Parry' => '10'),
  array('Stat_ID' => '110','Durability' => '180','Mana' => '0','Knockback' => '8','AttackSpeed' => '4','Damage' => '38','Parry' => '15')
);

/* `realmofheroes`.`wepons` */
$wepons = array(
  array('Artifact_ID' => '1','Name' => 'Iron Longsword','Stats' => '101','Price' => '150'),
  array('Artifact_ID' => '2','Name' => 'Dawnsteel Blade','Stats' => '102','Price' => '650'),
  array('Artifact_ID' => '3','Name' => 'Ashwood Bow','Stats' => '103','Price' => '120'),
  array('Artifact_ID' => '4','Name' => 'Gale Longbow','Stats' => '104','Price' => '600'),
  array('Artifact_ID' => '5','Name' => 'Apprentice Staff','Stats' => '105','Price' => '140'),
  array('Artifact_ID' => '6','Name' => 'Embercore Staff','Stats' => '106','Price' => '700'),
  array('Artifact_ID' => '7','Name' => 'Steel Daggers','Stats' => '107','Price' => '130'),
  array('Artifact_ID' => '8','Name' => 'Nightfang Daggers','Stats' => '108','Price' => '680'),
  array('Artifact_ID' => '9','Name' => 'Oak Warhammer','Stats' => '109','Price' => '160'),
  array('Artifact_ID' => '10','Name' => 'Granite Maul','Stats' => '110','Price' => '720')
);
