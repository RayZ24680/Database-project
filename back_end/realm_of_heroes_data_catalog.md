# Realm of Heroes sample data

Sample data for Phase 5. All names, values, and game rules below are fictional proposed demo content.

Includes 5 characters in distinct classes, 10 weapons, 5 armors, 5 items, 11 distinct moves, and 15 character-to-move assignments. Each character has Guard plus two class-specific moves. Five armors meet the assignment minimum of at least five records per table.

## Character catalog

### Aldric Dawnblade (Swordsman)

A disciplined frontline swordsman who balances offense and defense.

[HEALTH 150, DEFENSE 30, STRENGTH 28, MANA 40, SPEED 18, RANGE 1]

Starting equipment: Iron Longsword, Dawnwarden Plate, Ruby Heart Pendant.

- **Guard** — Gain 10 defense for the next enemy action. Target: self. Cooldown: 2 turns.
- **Crescent Slash** — Deal 24 raw damage to one enemy. Target: enemy. Cooldown: 2 turns.
- **Shieldbreaker** — Deal 12 raw damage and reduce defense by 8 for one turn. Target: enemy. Cooldown: 3 turns.

### Lyra Windshot (Archer)

A swift archer who controls distance and slows approaching enemies.

[HEALTH 100, DEFENSE 16, STRENGTH 24, MANA 60, SPEED 30, RANGE 8]

Starting equipment: Ashwood Bow, Ranger Leather, Windrunner Charm.

- **Guard** — Gain 10 defense for the next enemy action. Target: self. Cooldown: 2 turns.
- **Piercing Shot** — Deal 26 raw damage; despite its name, normal defense still applies. Target: enemy. Cooldown: 2 turns.
- **Pinning Arrow** — Deal 10 raw damage and reduce speed by 6 for one turn. Target: enemy. Cooldown: 3 turns.

### Mira Emberveil (Mage)

A fragile mage with a large mana reserve and elemental attacks.

[HEALTH 85, DEFENSE 12, STRENGTH 14, MANA 150, SPEED 22, RANGE 7]

Starting equipment: Apprentice Staff, Emberweave Robes, Sapphire Focus.

- **Guard** — Gain 10 defense for the next enemy action. Target: self. Cooldown: 2 turns.
- **Ember Burst** — Deal 30 raw damage to one enemy. Target: enemy. Cooldown: 2 turns.
- **Frost Bind** — Deal 12 raw damage and reduce speed by 8 for one turn. Target: enemy. Cooldown: 3 turns.

### Kael Nightstep (Assassin)

A fast assassin who trades resilience for burst damage.

[HEALTH 95, DEFENSE 14, STRENGTH 30, MANA 65, SPEED 38, RANGE 1]

Starting equipment: Steel Daggers, Shadowhide Vest, Fang Signet.

- **Guard** — Gain 10 defense for the next enemy action. Target: self. Cooldown: 2 turns.
- **Backstab** — Deal 28 raw damage to one enemy. Target: enemy. Cooldown: 2 turns.
- **Shadow Rush** — Gain 6 strength and 8 speed for one turn. Target: self. Cooldown: 3 turns.

### Borin Stoneguard (Tank)

A durable tank who absorbs attacks and disrupts enemies.

[HEALTH 210, DEFENSE 45, STRENGTH 22, MANA 30, SPEED 10, RANGE 1]

Starting equipment: Oak Warhammer, Stoneguard Bulwark, Giants Resolve.

- **Guard** — Gain 10 defense for the next enemy action. Target: self. Cooldown: 2 turns.
- **Seismic Slam** — Deal 20 raw damage and reduce speed by 4 for one turn. Target: enemy. Cooldown: 3 turns.
- **Iron Resolve** — Gain 18 defense and lose 3 speed for one turn. Target: self. Cooldown: 4 turns.

## Data conventions

- Sword, Bow, Staff, Dagger and Hammer are weapon subtypes; Armor and Item are categories.
- 1-5 character bases; 101-110 weapons; 201-205 armor; 301-305 items; 401-411 move effects
- Proposed demo units: health/mana/stat points, range and knockback in tiles, cooldown in turns; attack_speed is a relative rating; parry is percent; price is gold.
- Signed deltas on the specified target. Health decreases are raw damage before the application damage rule. No -9999 sentinel values.
- Item stats are equipped bonuses, armor impaired_mobility is a speed penalty, weapon mana is cost per weapon attack. No implicit move mana cost.
- Descriptions, move targets and durations are explanatory metadata outside the original schema; their storage or application rules must be implemented separately.

## Tables for import mapping

These names are consistent proposed SQL-style spellings of the handwritten schema. The JSON contains these same records as objects. No MySQL DDL was supplied, so these are not claimed to match an existing database exactly.

### character_statistics

16 records.

| stat_id | health | defense | strength | mana | speed | range |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | 150 | 30 | 28 | 40 | 18 | 1 |
| 2 | 100 | 16 | 24 | 60 | 30 | 8 |
| 3 | 85 | 12 | 14 | 150 | 22 | 7 |
| 4 | 95 | 14 | 30 | 65 | 38 | 1 |
| 5 | 210 | 45 | 22 | 30 | 10 | 1 |
| 401 | 0 | 10 | 0 | 0 | 0 | 0 |
| 402 | -24 | 0 | 0 | 0 | 0 | 0 |
| 403 | -12 | -8 | 0 | 0 | 0 | 0 |
| 404 | -26 | 0 | 0 | 0 | 0 | 0 |
| 405 | -10 | 0 | 0 | 0 | -6 | 0 |
| 406 | -30 | 0 | 0 | 0 | 0 | 0 |
| 407 | -12 | 0 | 0 | 0 | -8 | 0 |
| 408 | -28 | 0 | 0 | 0 | 0 | 0 |
| 409 | 0 | 0 | 6 | 0 | 8 | 0 |
| 410 | -20 | 0 | 0 | 0 | -4 | 0 |
| 411 | 0 | 18 | 0 | 0 | -3 | 0 |

### characters

5 records.

| character_id | name | class | stats | curr_weapon | curr_armor | curr_item |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | Aldric Dawnblade | Swordsman | 1 | 1 | 11 | 16 |
| 2 | Lyra Windshot | Archer | 2 | 3 | 12 | 17 |
| 3 | Mira Emberveil | Mage | 3 | 5 | 13 | 18 |
| 4 | Kael Nightstep | Assassin | 4 | 7 | 14 | 19 |
| 5 | Borin Stoneguard | Tank | 5 | 9 | 15 | 20 |

### artifacts

20 records.

| artifact_id | stats | name | type | price |
| --- | --- | --- | --- | --- |
| 1 | 101 | Iron Longsword | Sword | 150 |
| 2 | 102 | Dawnsteel Blade | Sword | 650 |
| 3 | 103 | Ashwood Bow | Bow | 120 |
| 4 | 104 | Gale Longbow | Bow | 600 |
| 5 | 105 | Apprentice Staff | Staff | 140 |
| 6 | 106 | Embercore Staff | Staff | 700 |
| 7 | 107 | Steel Daggers | Dagger | 130 |
| 8 | 108 | Nightfang Daggers | Dagger | 680 |
| 9 | 109 | Oak Warhammer | Hammer | 160 |
| 10 | 110 | Granite Maul | Hammer | 720 |
| 11 | 201 | Dawnwarden Plate | Armor | 400 |
| 12 | 202 | Ranger Leather | Armor | 280 |
| 13 | 203 | Emberweave Robes | Armor | 250 |
| 14 | 204 | Shadowhide Vest | Armor | 300 |
| 15 | 205 | Stoneguard Bulwark | Armor | 500 |
| 16 | 301 | Ruby Heart Pendant | Item | 220 |
| 17 | 302 | Windrunner Charm | Item | 240 |
| 18 | 303 | Sapphire Focus | Item | 260 |
| 19 | 304 | Fang Signet | Item | 280 |
| 20 | 305 | Giants Resolve | Item | 300 |

### weapon_statistics

10 records.

| stat_id | durability | mana | knockback | attack_speed | damage | parry |
| --- | --- | --- | --- | --- | --- | --- |
| 101 | 100 | 0 | 2 | 10 | 18 | 12 |
| 102 | 140 | 0 | 3 | 12 | 28 | 18 |
| 103 | 70 | 0 | 1 | 12 | 15 | 0 |
| 104 | 100 | 0 | 2 | 14 | 24 | 0 |
| 105 | 65 | 5 | 1 | 8 | 20 | 3 |
| 106 | 90 | 8 | 2 | 9 | 32 | 5 |
| 107 | 60 | 0 | 0 | 18 | 12 | 5 |
| 108 | 85 | 0 | 1 | 22 | 20 | 8 |
| 109 | 130 | 0 | 5 | 5 | 25 | 10 |
| 110 | 180 | 0 | 8 | 4 | 38 | 15 |

### armor_statistics

5 records.

| stat_id | durability | defense | thorns | impaired_mobility |
| --- | --- | --- | --- | --- |
| 201 | 160 | 22 | 2 | 5 |
| 202 | 100 | 12 | 0 | 1 |
| 203 | 70 | 7 | 0 | 0 |
| 204 | 90 | 10 | 1 | 0 |
| 205 | 220 | 35 | 5 | 8 |

### item_statistics

5 records.

| stat_id | durability | health | damage | strength | speed | mana |
| --- | --- | --- | --- | --- | --- | --- |
| 301 | 80 | 30 | 0 | 2 | 0 | 0 |
| 302 | 65 | 0 | 0 | 0 | 6 | 5 |
| 303 | 70 | 0 | 3 | 0 | 0 | 40 |
| 304 | 60 | 0 | 5 | 4 | 2 | 0 |
| 305 | 100 | 45 | 0 | 5 | -2 | 0 |

### wieldable_weapon

5 records.

| character_type | weapon_type |
| --- | --- |
| Swordsman | Sword |
| Archer | Bow |
| Mage | Staff |
| Assassin | Dagger |
| Tank | Hammer |

### weaknesses

5 records.

| weak | strong |
| --- | --- |
| Swordsman | Mage |
| Mage | Assassin |
| Assassin | Tank |
| Tank | Archer |
| Archer | Swordsman |

### moves

11 records.

| move_id | move_effect | cooldown | name |
| --- | --- | --- | --- |
| 1 | 401 | 2 | Guard |
| 2 | 402 | 2 | Crescent Slash |
| 3 | 403 | 3 | Shieldbreaker |
| 4 | 404 | 2 | Piercing Shot |
| 5 | 405 | 3 | Pinning Arrow |
| 6 | 406 | 2 | Ember Burst |
| 7 | 407 | 3 | Frost Bind |
| 8 | 408 | 2 | Backstab |
| 9 | 409 | 3 | Shadow Rush |
| 10 | 410 | 3 | Seismic Slam |
| 11 | 411 | 4 | Iron Resolve |

### has_moves

15 records.

| character | moves |
| --- | --- |
| 1 | 1 |
| 1 | 2 |
| 1 | 3 |
| 2 | 1 |
| 2 | 4 |
| 2 | 5 |
| 3 | 1 |
| 3 | 6 |
| 3 | 7 |
| 4 | 1 |
| 4 | 8 |
| 4 | 9 |
| 5 | 1 |
| 5 | 10 |
| 5 | 11 |

## Implementation notes

1. Confirm the final CREATE TABLE statements before converting these records to INSERT statements. The assignment requires separate table-creation and sample-data SQL files and validation in MySQL. This package supplies the mock data portion, not a completed Phase 5 submission.
2. The diagram has one Artifacts.Stats field pointing to three statistics tables. Distinct ID ranges make these sample references unambiguous, but do not solve foreign-key enforcement. Choose an enforceable final subtype design before import.
3. The diagram links wieldable weapons by character class. The separate wieldable_weapon relation supplies this information; a duplicate list is intentionally omitted from characters. Confirm removal of that redundant field in the final normalization documentation.
4. Artifact type is interpreted as a weapon subtype or Armor/Item because the diagram links type to wieldable_weapon. If the implementation instead stores only Weapon/Armor/Item, retain weapon subtype in a separate field or relation.
5. Move effects use the actual six diagram fields: health, defense, strength, mana, speed, range. The prose example uses a different vector ordering and a -9999 marker. This package uses labeled fields and ordinary deltas; target and duration need explicit application rules or schema fields. Do not clamp negative move-effect stats to zero.
6. The UI placeholders include agility and weapon defense, which are not fields in the supplied character/weapon stats tables. Map Health to HP, retain Speed and Range, and agree on any additional fields before populating the UI. Do not silently equate agility with range or weapon parry with defense.
7. Weakness pairs mean the weak class is disadvantaged against the strong class. This demo uses a five-class cycle. It does not define a damage multiplier. Armor and items have no class restrictions in the supplied schema; the starting loadouts are suggestions, not restrictions.
8. Current equipment references artifact IDs, while stats references use stat IDs. The starting weapon for each character is checked against its allowed weapon type. Prices are gold; higher-priced weapons are upgrades, not a claim of tested game balance.

## Verification and AI disclosure

AI assisted with inventing fictional game content, arranging it into the supplied relational structure, and generating the catalog and JSON. Automated checks verified unique IDs, valid statistics and equipment references, allowed starting weapon types, five or more records in every represented relation, ten weapons, and three correctly assigned moves per character. JSON was generated from the same records as this catalog.

No MySQL server was used and no UI integration was tested. The final SQL still requires MySQL validation, the 3NF documentation requires verification, and UI integration evidence remains to be captured. Supplemental descriptions and move rules need agreement before implementation.

