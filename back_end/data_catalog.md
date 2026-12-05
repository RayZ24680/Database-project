# Realm of Heroes expanded data catalog

14 characters, 7 classes, 35 weapons, 10 armors, and 20 items. Original records are retained. See README.txt for import steps and schema integration notes.

## Class design

| Class | Role and stat rationale | Two characters |
| --- | --- | --- |
| Swordsman | Balanced health, defense and melee strength | Aldric Dawnblade, Serena Brightsteel |
| Archer | Long range and speed; lower defense | Lyra Windshot, Rowan Hawkeye |
| Mage | High mana and spell reach; low health and physical strength | Mira Emberveil, Orin Frostwhisper |
| Assassin | Highest speed and high strength; limited durability | Kael Nightstep, Vex Duskrunner |
| Tank | Highest health and defense; lowest speed | Borin Stoneguard, Hilda Ironroot |
| Spearman | Moderate durability and speed; melee reach 3 | Darius Longreach, Nessa Stormlance |
| Healer | High mana, moderate health, low physical strength; healing and protection | Elara Dawnmend, Tomas Lightwell |

## New character summaries

### Serena Brightsteel - Swordsman

An agile duelist who sacrifices some armor for stronger, quicker sword strikes.

[HEALTH 140, DEFENSE 26, STRENGTH 31, MANA 45, SPEED 21, RANGE 1]

Moves: Guard, Crescent Slash, Shieldbreaker.

### Rowan Hawkeye - Archer

A patient marksman with stronger shots and sturdier armor, but less speed than Lyra.

[HEALTH 110, DEFENSE 18, STRENGTH 26, MANA 50, SPEED 27, RANGE 8]

Moves: Guard, Piercing Shot, Pinning Arrow.

### Orin Frostwhisper - Mage

A careful frost mage who trades mobility for longer spell reach and modest protection.

[HEALTH 90, DEFENSE 14, STRENGTH 12, MANA 140, SPEED 20, RANGE 8]

Moves: Guard, Ember Burst, Frost Bind.

### Vex Duskrunner - Assassin

A resilient infiltrator who trades a little burst damage and speed for survivability.

[HEALTH 100, DEFENSE 16, STRENGTH 28, MANA 60, SPEED 36, RANGE 1]

Moves: Guard, Backstab, Shadow Rush.

### Hilda Ironroot - Tank

A slow heavy defender with exceptional health and powerful hammer strikes.

[HEALTH 225, DEFENSE 42, STRENGTH 25, MANA 25, SPEED 8, RANGE 1]

Moves: Guard, Seismic Slam, Iron Resolve.

### Darius Longreach - Spearman

A disciplined lancer who keeps melee attackers at spear reach and punishes reckless advances.

[HEALTH 130, DEFENSE 22, STRENGTH 27, MANA 45, SPEED 25, RANGE 3]

Moves: Guard, Lunging Thrust, Sweeping Trip.

### Nessa Stormlance - Spearman

A mobile lancer who favors fast thrusts and footwork over heavier protection.

[HEALTH 120, DEFENSE 20, STRENGTH 29, MANA 50, SPEED 28, RANGE 3]

Moves: Guard, Lunging Thrust, Sweeping Trip.

### Elara Dawnmend - Healer

A support caster who restores health and steadies allies, with limited direct physical power.

[HEALTH 110, DEFENSE 18, STRENGTH 12, MANA 160, SPEED 20, RANGE 5]

Moves: Guard, Restoring Light, Sanctuary.

### Tomas Lightwell - Healer

A sturdy support caster who trades speed and mana capacity for greater resilience.

[HEALTH 125, DEFENSE 20, STRENGTH 10, MANA 145, SPEED 17, RANGE 5]

Moves: Guard, Restoring Light, Sanctuary.

## Complete table records

Rows marked New are the expansion; Existing rows are preserved from init.sql.

### characterstats

| Status | Stat_ID | Health | Defense | Strength | Mana | Speed | range |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Existing | 1 | 150 | 30 | 28 | 40 | 18 | 1 |
| Existing | 2 | 100 | 16 | 24 | 60 | 30 | 8 |
| Existing | 3 | 85 | 12 | 14 | 150 | 22 | 7 |
| Existing | 4 | 95 | 14 | 30 | 65 | 38 | 1 |
| Existing | 5 | 210 | 45 | 22 | 30 | 10 | 1 |
| Existing | 401 | 0 | 10 | 0 | 0 | 0 | 0 |
| Existing | 402 | -24 | 0 | 0 | 0 | 0 | 0 |
| Existing | 403 | -12 | -8 | 0 | 0 | 0 | 0 |
| Existing | 404 | -26 | 0 | 0 | 0 | 0 | 0 |
| Existing | 405 | -10 | 0 | 0 | 0 | -6 | 0 |
| Existing | 406 | -30 | 0 | 0 | 0 | 0 | 0 |
| Existing | 407 | -12 | 0 | 0 | 0 | -8 | 0 |
| Existing | 408 | -28 | 0 | 0 | 0 | 0 | 0 |
| Existing | 409 | 0 | 0 | 6 | 0 | 8 | 0 |
| Existing | 410 | -20 | 0 | 0 | 0 | -4 | 0 |
| Existing | 411 | 0 | 18 | 0 | 0 | -3 | 0 |
| New | 6 | 140 | 26 | 31 | 45 | 21 | 1 |
| New | 7 | 110 | 18 | 26 | 50 | 27 | 8 |
| New | 8 | 90 | 14 | 12 | 140 | 20 | 8 |
| New | 9 | 100 | 16 | 28 | 60 | 36 | 1 |
| New | 10 | 225 | 42 | 25 | 25 | 8 | 1 |
| New | 11 | 130 | 22 | 27 | 45 | 25 | 3 |
| New | 12 | 120 | 20 | 29 | 50 | 28 | 3 |
| New | 13 | 110 | 18 | 12 | 160 | 20 | 5 |
| New | 14 | 125 | 20 | 10 | 145 | 17 | 5 |
| New | 412 | -25 | 0 | 0 | 0 | 0 | 0 |
| New | 413 | -10 | 0 | 0 | 0 | -7 | 0 |
| New | 414 | 28 | 0 | 0 | 0 | 0 | 0 |
| New | 415 | 0 | 12 | 0 | 0 | 0 | 0 |

### armorstats

| Status | Stat_ID | Durability | Defense | Thorns | ImpairMovement |
| --- | --- | --- | --- | --- | --- |
| Existing | 201 | 160 | 22 | 2 | 5 |
| Existing | 202 | 100 | 12 | 0 | 1 |
| Existing | 203 | 70 | 7 | 0 | 0 |
| Existing | 204 | 90 | 10 | 1 | 0 |
| Existing | 205 | 220 | 35 | 5 | 8 |
| New | 206 | 135 | 18 | 1 | 3 |
| New | 207 | 80 | 9 | 0 | 0 |
| New | 208 | 140 | 16 | 8 | 4 |
| New | 209 | 100 | 13 | 0 | 0 |
| New | 210 | 260 | 42 | 4 | 12 |

### itemstats

| Status | Stat_ID | Durability | Health | Damage | Strength | Speed | Mana |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Existing | 301 | 80 | 30 | 0 | 2 | 0 | 0 |
| Existing | 302 | 65 | 0 | 0 | 0 | 6 | 5 |
| Existing | 303 | 70 | 0 | 3 | 0 | 0 | 40 |
| Existing | 304 | 60 | 0 | 5 | 4 | 2 | 0 |
| Existing | 305 | 100 | 45 | 0 | 5 | -2 | 0 |
| New | 306 | 70 | 20 | 0 | 0 | 0 | 5 |
| New | 307 | 75 | 10 | 0 | 0 | 0 | 35 |
| New | 308 | 55 | 0 | 2 | 0 | 5 | 0 |
| New | 309 | 90 | 0 | 1 | 6 | 0 | 0 |
| New | 310 | 65 | 0 | 7 | 0 | 0 | 10 |
| New | 311 | 110 | 40 | 0 | 2 | -1 | 0 |
| New | 312 | 60 | 0 | 0 | 0 | 8 | 0 |
| New | 313 | 70 | 0 | 2 | 0 | -1 | 55 |
| New | 314 | 80 | 10 | 3 | 3 | 2 | 0 |
| New | 315 | 85 | 15 | 2 | 4 | 0 | 0 |
| New | 316 | 75 | 25 | 0 | 0 | 1 | 25 |
| New | 317 | 60 | -10 | 8 | 5 | 1 | 0 |
| New | 318 | 130 | 60 | 0 | 4 | -4 | 0 |
| New | 319 | 80 | 0 | 3 | 0 | 4 | 15 |
| New | 320 | 100 | 35 | 4 | 2 | 2 | 25 |

### weaponstats

| Status | Stat_ID | Durability | Mana | Knockback | AttackSpeed | Damage | Parry |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Existing | 101 | 100 | 0 | 2 | 10 | 18 | 12 |
| Existing | 102 | 140 | 0 | 3 | 12 | 28 | 18 |
| Existing | 103 | 70 | 0 | 1 | 12 | 15 | 0 |
| Existing | 104 | 100 | 0 | 2 | 14 | 24 | 0 |
| Existing | 105 | 65 | 5 | 1 | 8 | 20 | 3 |
| Existing | 106 | 90 | 8 | 2 | 9 | 32 | 5 |
| Existing | 107 | 60 | 0 | 0 | 18 | 12 | 5 |
| Existing | 108 | 85 | 0 | 1 | 22 | 20 | 8 |
| Existing | 109 | 130 | 0 | 5 | 5 | 25 | 10 |
| Existing | 110 | 180 | 0 | 8 | 4 | 38 | 15 |
| New | 111 | 80 | 0 | 1 | 11 | 12 | 8 |
| New | 112 | 130 | 0 | 2 | 9 | 20 | 25 |
| New | 113 | 160 | 0 | 5 | 7 | 36 | 12 |
| New | 114 | 55 | 0 | 0 | 15 | 10 | 0 |
| New | 115 | 90 | 0 | 1 | 13 | 20 | 0 |
| New | 116 | 110 | 0 | 3 | 11 | 34 | 0 |
| New | 117 | 55 | 3 | 0 | 9 | 12 | 2 |
| New | 118 | 85 | 6 | 2 | 8 | 26 | 4 |
| New | 119 | 110 | 10 | 3 | 7 | 40 | 6 |
| New | 120 | 45 | 0 | 0 | 19 | 8 | 3 |
| New | 121 | 75 | 0 | 1 | 20 | 16 | 10 |
| New | 122 | 95 | 0 | 1 | 24 | 25 | 8 |
| New | 123 | 100 | 0 | 3 | 6 | 17 | 7 |
| New | 124 | 150 | 0 | 6 | 5 | 31 | 12 |
| New | 125 | 210 | 0 | 10 | 3 | 48 | 18 |
| New | 126 | 75 | 0 | 2 | 11 | 13 | 8 |
| New | 127 | 100 | 0 | 3 | 10 | 19 | 12 |
| New | 128 | 125 | 0 | 4 | 12 | 25 | 14 |
| New | 129 | 150 | 0 | 5 | 10 | 32 | 20 |
| New | 130 | 175 | 0 | 6 | 9 | 39 | 18 |
| New | 131 | 50 | 2 | 0 | 12 | 7 | 0 |
| New | 132 | 65 | 3 | 0 | 13 | 11 | 1 |
| New | 133 | 80 | 4 | 1 | 12 | 16 | 2 |
| New | 134 | 95 | 5 | 1 | 11 | 21 | 3 |
| New | 135 | 110 | 6 | 2 | 10 | 27 | 4 |

### characters

| Status | ID | Name | Class | WeaponType | Stats | Description | Image |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Existing | 1 | Aldric Dawnblade | Swordsman | Sword | 1 | A disciplined frontline swordsman who balances offense and defense. | img\aldric_01_standing.png |
| Existing | 2 | Lyra Windshot | Archer | Bow | 2 | A swift archer who controls distance and slows approaching enemies. | img\lyra_01_standing.png |
| Existing | 3 | Mira Emberveil | Mage | Staff | 3 | A fragile mage with a large mana reserve and elemental attacks. | img\mira_01_standing.png |
| Existing | 4 | Kael Nightstep | Assassin | Dagger | 4 | A fast assassin who trades resilience for burst damage. | img\kael_01_standing.png |
| Existing | 5 | Borin Stoneguard | Tank | Hammer | 5 | A durable tank that absorbs attacks and disrupts enemies. | img\borin_01_standing.png |
| New | 6 | Serena Brightsteel | Swordsman | Sword | 6 | An agile duelist who sacrifices some armor for stronger, quicker sword strikes. | img/serena_01_standing.png |
| New | 7 | Rowan Hawkeye | Archer | Bow | 7 | A patient marksman with stronger shots and sturdier armor, but less speed than Lyra. | img/rowan_01_standing.png |
| New | 8 | Orin Frostwhisper | Mage | Staff | 8 | A careful frost mage who trades mobility for longer spell reach and modest protection. | img/orin_01_standing.png |
| New | 9 | Vex Duskrunner | Assassin | Dagger | 9 | A resilient infiltrator who trades a little burst damage and speed for survivability. | img/vex_01_standing.png |
| New | 10 | Hilda Ironroot | Tank | Hammer | 10 | A slow heavy defender with exceptional health and powerful hammer strikes. | img/hilda_01_standing.png |
| New | 11 | Darius Longreach | Spearman | Spear | 11 | A disciplined lancer who keeps melee attackers at spear reach and punishes reckless advances. | img/darius_01_standing.png |
| New | 12 | Nessa Stormlance | Spearman | Spear | 12 | A mobile lancer who favors fast thrusts and footwork over heavier protection. | img/nessa_01_standing.png |
| New | 13 | Elara Dawnmend | Healer | Wand | 13 | A support caster who restores health and steadies allies, with limited direct physical power. | img/elara_01_standing.png |
| New | 14 | Tomas Lightwell | Healer | Wand | 14 | A sturdy support caster who trades speed and mana capacity for greater resilience. | img/tomas_01_standing.png |

### move

| Status | Move_ID | Name | Cooldown | Effects |
| --- | --- | --- | --- | --- |
| Existing | 1 | Guard | 2 | 401 |
| Existing | 2 | Crescent Slash | 2 | 402 |
| Existing | 3 | Shieldbreaker | 3 | 403 |
| Existing | 4 | Piercing Shot | 2 | 404 |
| Existing | 5 | Pinning Arrow | 3 | 405 |
| Existing | 6 | Ember Burst | 2 | 406 |
| Existing | 7 | Frost Bind | 3 | 407 |
| Existing | 8 | Backstab | 2 | 408 |
| Existing | 9 | Shadow Rush | 3 | 409 |
| Existing | 10 | Seismic Slam | 3 | 410 |
| Existing | 11 | Iron Resolve | 4 | 411 |
| New | 12 | Lunging Thrust | 2 | 412 |
| New | 13 | Sweeping Trip | 3 | 413 |
| New | 14 | Restoring Light | 2 | 414 |
| New | 15 | Sanctuary | 3 | 415 |

### armor

| Status | Artifact_ID | Name | Stats | Price |
| --- | --- | --- | --- | --- |
| Existing | 11 | Dawnwarden Plate | 201 | 400 |
| Existing | 12 | Ranger Leather | 202 | 280 |
| Existing | 13 | Emberweave Robes | 203 | 250 |
| Existing | 14 | Shadowhide Vest | 204 | 300 |
| Existing | 15 | Stoneguard Bulwark | 205 | 500 |
| New | 46 | Lancers Scale | 206 | 330 |
| New | 47 | Dawnmender Vestments | 207 | 260 |
| New | 48 | Briarhide Mail | 208 | 420 |
| New | 49 | Swiftwind Jerkin | 209 | 350 |
| New | 50 | Citadel Plate | 210 | 800 |

### items

| Status | Artifact_ID | Name | Stats | Price |
| --- | --- | --- | --- | --- |
| Existing | 16 | Ruby Heart Pendant | 301 | 220 |
| Existing | 17 | Windrunner Charm | 302 | 240 |
| Existing | 18 | Sapphire Focus | 303 | 260 |
| Existing | 19 | Fang Signet | 304 | 280 |
| Existing | 20 | Giant's Resolve | 305 | 300 |
| New | 51 | Amber Vitality Brooch | 306 | 180 |
| New | 52 | Moonwell Locket | 307 | 300 |
| New | 53 | Falcon Feather Charm | 308 | 240 |
| New | 54 | Iron Grip Ring | 309 | 250 |
| New | 55 | Emberstone Pendant | 310 | 320 |
| New | 56 | Oakheart Talisman | 311 | 330 |
| New | 57 | Quickstep Anklet | 312 | 280 |
| New | 58 | Sages Crystal | 313 | 380 |
| New | 59 | Duelists Crest | 314 | 300 |
| New | 60 | Lancers Knot | 315 | 270 |
| New | 61 | Mercy Pearl | 316 | 350 |
| New | 62 | Obsidian Fang | 317 | 390 |
| New | 63 | Stoneheart Idol | 318 | 420 |
| New | 64 | Twilight Compass | 319 | 310 |
| New | 65 | Phoenix Seal | 320 | 600 |

### weapons

| Status | Artifact_ID | Name | Stats | Price |
| --- | --- | --- | --- | --- |
| Existing | 1 | Iron Longsword | 101 | 150 |
| Existing | 2 | Dawnsteel Blade | 102 | 650 |
| Existing | 3 | Ashwood Bow | 103 | 120 |
| Existing | 4 | Gale Longbow | 104 | 600 |
| Existing | 5 | Apprentice Staff | 105 | 140 |
| Existing | 6 | Embercore Staff | 106 | 700 |
| Existing | 7 | Steel Daggers | 107 | 130 |
| Existing | 8 | Nightfang Daggers | 108 | 680 |
| Existing | 9 | Oak Warhammer | 109 | 160 |
| Existing | 10 | Granite Maul | 110 | 720 |
| New | 21 | Recruit Saber | 111 | 60 |
| New | 22 | Silver Bastion | 112 | 350 |
| New | 23 | Royal Greatblade | 113 | 900 |
| New | 24 | Willow Shortbow | 114 | 55 |
| New | 25 | Hunters Recurve | 115 | 320 |
| New | 26 | Stormstring Bow | 116 | 880 |
| New | 27 | Willow Sparkstaff | 117 | 65 |
| New | 28 | Frostglass Staff | 118 | 380 |
| New | 29 | Archmage Scepter | 119 | 950 |
| New | 30 | Copper Knives | 120 | 50 |
| New | 31 | Dusksteel Blades | 121 | 330 |
| New | 32 | Phantom Fangs | 122 | 900 |
| New | 33 | Militia Mallet | 123 | 70 |
| New | 34 | Ironroot Crusher | 124 | 370 |
| New | 35 | Titan Breaker | 125 | 980 |
| New | 36 | Ashwood Spear | 126 | 65 |
| New | 37 | Iron Pike | 127 | 160 |
| New | 38 | Stormlance | 128 | 380 |
| New | 39 | Sentinel Glaive | 129 | 680 |
| New | 40 | Skyreach Halberd | 130 | 950 |
| New | 41 | Novice Willow Wand | 131 | 60 |
| New | 42 | Dawnmend Wand | 132 | 150 |
| New | 43 | Sunstone Rod | 133 | 340 |
| New | 44 | Sanctuary Wand | 134 | 620 |
| New | 45 | Aurora Scepter | 135 | 900 |

### usableweapons

| Status | CharacterClass | WeaponType |
| --- | --- | --- |
| Existing | Archer | Bow |
| Existing | Assassin | Dagger |
| Existing | Mage | Staff |
| Existing | Swordsman | Sword |
| Existing | Tank | Hammer |
| New | Spearman | Spear |
| New | Healer | Wand |

### compare

| Status | Weak | Strong |
| --- | --- | --- |
| Existing | Archer | Swordsman |
| Existing | Assassin | Tank |
| Existing | Mage | Assassin |
| Existing | Swordsman | Mage |
| Existing | Tank | Archer |
| New | Assassin | Spearman |
| New | Spearman | Mage |
| New | Mage | Healer |
| New | Healer | Swordsman |

### charactermoves

| Status | CharcterID | MoveID |
| --- | --- | --- |
| Existing | 1 | 1 |
| Existing | 1 | 2 |
| Existing | 1 | 3 |
| Existing | 2 | 1 |
| Existing | 2 | 4 |
| Existing | 2 | 5 |
| Existing | 3 | 1 |
| Existing | 3 | 6 |
| Existing | 3 | 7 |
| Existing | 4 | 1 |
| Existing | 4 | 8 |
| Existing | 4 | 9 |
| Existing | 5 | 1 |
| Existing | 5 | 10 |
| Existing | 5 | 11 |
| New | 6 | 1 |
| New | 6 | 2 |
| New | 6 | 3 |
| New | 7 | 1 |
| New | 7 | 4 |
| New | 7 | 5 |
| New | 8 | 1 |
| New | 8 | 6 |
| New | 8 | 7 |
| New | 9 | 1 |
| New | 9 | 8 |
| New | 9 | 9 |
| New | 10 | 1 |
| New | 10 | 10 |
| New | 10 | 11 |
| New | 11 | 1 |
| New | 11 | 12 |
| New | 11 | 13 |
| New | 12 | 1 |
| New | 12 | 12 |
| New | 12 | 13 |
| New | 13 | 1 |
| New | 13 | 14 |
| New | 13 | 15 |
| New | 14 | 1 |
| New | 14 | 14 |
| New | 14 | 15 |

## Weapon types and image files

| Table | ID | Name | Weapon type | Image |
| --- | --- | --- | --- | --- |
| characters | 1 | Aldric Dawnblade | - | img/aldric_01_standing.png |
| characters | 2 | Lyra Windshot | - | img/lyra_01_standing.png |
| characters | 3 | Mira Emberveil | - | img/mira_01_standing.png |
| characters | 4 | Kael Nightstep | - | img/kael_01_standing.png |
| characters | 5 | Borin Stoneguard | - | img/borin_01_standing.png |
| characters | 6 | Serena Brightsteel | - | img/serena_01_standing.png |
| characters | 7 | Rowan Hawkeye | - | img/rowan_01_standing.png |
| characters | 8 | Orin Frostwhisper | - | img/orin_01_standing.png |
| characters | 9 | Vex Duskrunner | - | img/vex_01_standing.png |
| characters | 10 | Hilda Ironroot | - | img/hilda_01_standing.png |
| characters | 11 | Darius Longreach | - | img/darius_01_standing.png |
| characters | 12 | Nessa Stormlance | - | img/nessa_01_standing.png |
| characters | 13 | Elara Dawnmend | - | img/elara_01_standing.png |
| characters | 14 | Tomas Lightwell | - | img/tomas_01_standing.png |
| weapons | 1 | Iron Longsword | Sword | img/artifact_001_iron_longsword.png |
| weapons | 2 | Dawnsteel Blade | Sword | img/artifact_002_dawnsteel_blade.png |
| weapons | 3 | Ashwood Bow | Bow | img/artifact_003_ashwood_bow.png |
| weapons | 4 | Gale Longbow | Bow | img/artifact_004_gale_longbow.png |
| weapons | 5 | Apprentice Staff | Staff | img/artifact_005_apprentice_staff.png |
| weapons | 6 | Embercore Staff | Staff | img/artifact_006_embercore_staff.png |
| weapons | 7 | Steel Daggers | Dagger | img/artifact_007_steel_daggers.png |
| weapons | 8 | Nightfang Daggers | Dagger | img/artifact_008_nightfang_daggers.png |
| weapons | 9 | Oak Warhammer | Hammer | img/artifact_009_oak_warhammer.png |
| weapons | 10 | Granite Maul | Hammer | img/artifact_010_granite_maul.png |
| weapons | 21 | Recruit Saber | Sword | img/artifact_021_recruit_saber.png |
| weapons | 22 | Silver Bastion | Sword | img/artifact_022_silver_bastion.png |
| weapons | 23 | Royal Greatblade | Sword | img/artifact_023_royal_greatblade.png |
| weapons | 24 | Willow Shortbow | Bow | img/artifact_024_willow_shortbow.png |
| weapons | 25 | Hunters Recurve | Bow | img/artifact_025_hunters_recurve.png |
| weapons | 26 | Stormstring Bow | Bow | img/artifact_026_stormstring_bow.png |
| weapons | 27 | Willow Sparkstaff | Staff | img/artifact_027_willow_sparkstaff.png |
| weapons | 28 | Frostglass Staff | Staff | img/artifact_028_frostglass_staff.png |
| weapons | 29 | Archmage Scepter | Staff | img/artifact_029_archmage_scepter.png |
| weapons | 30 | Copper Knives | Dagger | img/artifact_030_copper_knives.png |
| weapons | 31 | Dusksteel Blades | Dagger | img/artifact_031_dusksteel_blades.png |
| weapons | 32 | Phantom Fangs | Dagger | img/artifact_032_phantom_fangs.png |
| weapons | 33 | Militia Mallet | Hammer | img/artifact_033_militia_mallet.png |
| weapons | 34 | Ironroot Crusher | Hammer | img/artifact_034_ironroot_crusher.png |
| weapons | 35 | Titan Breaker | Hammer | img/artifact_035_titan_breaker.png |
| weapons | 36 | Ashwood Spear | Spear | img/artifact_036_ashwood_spear.png |
| weapons | 37 | Iron Pike | Spear | img/artifact_037_iron_pike.png |
| weapons | 38 | Stormlance | Spear | img/artifact_038_stormlance.png |
| weapons | 39 | Sentinel Glaive | Spear | img/artifact_039_sentinel_glaive.png |
| weapons | 40 | Skyreach Halberd | Spear | img/artifact_040_skyreach_halberd.png |
| weapons | 41 | Novice Willow Wand | Wand | img/artifact_041_novice_willow_wand.png |
| weapons | 42 | Dawnmend Wand | Wand | img/artifact_042_dawnmend_wand.png |
| weapons | 43 | Sunstone Rod | Wand | img/artifact_043_sunstone_rod.png |
| weapons | 44 | Sanctuary Wand | Wand | img/artifact_044_sanctuary_wand.png |
| weapons | 45 | Aurora Scepter | Wand | img/artifact_045_aurora_scepter.png |
| armor | 11 | Dawnwarden Plate | - | img/artifact_011_dawnwarden_plate.png |
| armor | 12 | Ranger Leather | - | img/artifact_012_ranger_leather.png |
| armor | 13 | Emberweave Robes | - | img/artifact_013_emberweave_robes.png |
| armor | 14 | Shadowhide Vest | - | img/artifact_014_shadowhide_vest.png |
| armor | 15 | Stoneguard Bulwark | - | img/artifact_015_stoneguard_bulwark.png |
| armor | 46 | Lancers Scale | - | img/artifact_046_lancers_scale.png |
| armor | 47 | Dawnmender Vestments | - | img/artifact_047_dawnmender_vestments.png |
| armor | 48 | Briarhide Mail | - | img/artifact_048_briarhide_mail.png |
| armor | 49 | Swiftwind Jerkin | - | img/artifact_049_swiftwind_jerkin.png |
| armor | 50 | Citadel Plate | - | img/artifact_050_citadel_plate.png |
| items | 16 | Ruby Heart Pendant | - | img/artifact_016_ruby_heart_pendant.png |
| items | 17 | Windrunner Charm | - | img/artifact_017_windrunner_charm.png |
| items | 18 | Sapphire Focus | - | img/artifact_018_sapphire_focus.png |
| items | 19 | Fang Signet | - | img/artifact_019_fang_signet.png |
| items | 20 | Giant's Resolve | - | img/artifact_020_giant_s_resolve.png |
| items | 51 | Amber Vitality Brooch | - | img/artifact_051_amber_vitality_brooch.png |
| items | 52 | Moonwell Locket | - | img/artifact_052_moonwell_locket.png |
| items | 53 | Falcon Feather Charm | - | img/artifact_053_falcon_feather_charm.png |
| items | 54 | Iron Grip Ring | - | img/artifact_054_iron_grip_ring.png |
| items | 55 | Emberstone Pendant | - | img/artifact_055_emberstone_pendant.png |
| items | 56 | Oakheart Talisman | - | img/artifact_056_oakheart_talisman.png |
| items | 57 | Quickstep Anklet | - | img/artifact_057_quickstep_anklet.png |
| items | 58 | Sages Crystal | - | img/artifact_058_sages_crystal.png |
| items | 59 | Duelists Crest | - | img/artifact_059_duelists_crest.png |
| items | 60 | Lancers Knot | - | img/artifact_060_lancers_knot.png |
| items | 61 | Mercy Pearl | - | img/artifact_061_mercy_pearl.png |
| items | 62 | Obsidian Fang | - | img/artifact_062_obsidian_fang.png |
| items | 63 | Stoneheart Idol | - | img/artifact_063_stoneheart_idol.png |
| items | 64 | Twilight Compass | - | img/artifact_064_twilight_compass.png |
| items | 65 | Phoenix Seal | - | img/artifact_065_phoenix_seal.png |
