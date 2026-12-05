Realm of Heroes expanded data and images

Contents
- expansion_inserts.sql: new records only, using exact table/column names from init.sql.
- new_data.json: the same additions for manual import or conversion.
- full_snapshot.json: original records plus additions for reference, not a second import.
- data_catalog.md: readable tables and class design rationale.
- asset_mapping.json: image filenames for all characters and artifacts; weapon types included.
- img/: one standing image per character and one image per artifact.
- image_prompts.json: image generation prompts, provenance and file hashes.
- image_gallery.html: open locally to browse all 79 images.
- validation_report.json: checks and limitations.

Final totals: 14 characters (2 in each of 7 classes), 35 weapons (5 per class),
10 armor sets, 20 items. The items include 15 NEW items plus the original five.
New classes: Spearman and Healer. Every character has exactly three moves.
Existing five character portraits are reused. 74 new images are included:
9 characters and 65 artifacts. Final image folder contains 79 PNG files.

Import
Use the supplied init.sql first in a test copy of realmofheroes, then import
expansion_inserts.sql ONCE into that selected database. Existing records are
preserved. Back up the database before applying to the shared instance.
Do not reimport the additions: duplicate primary keys intentionally raise errors.
Stop on any SQL error and ROLLBACK instead of continuing to COMMIT.
No CREATE TABLE or ALTER TABLE is needed for the expansion inserts.
Local validation used SQLite plus structural checks; final MariaDB/MySQL execution
and browser testing remain required before submission.

Images and weapon compatibility
Copy the contents of img/ into front_end/img/. New character Image values use
URL-friendly forward slashes. Original Image values are preserved in the snapshot.
The current armor/items/weapons tables have no Image column, and weapons has no
WeaponType column. asset_mapping.json supplies these associations by table and ID;
the frontend/backend must load the mapping or an agreed schema extension.
Do not infer weapon type from ID ranges. Dagger images show a matched pair as one asset.
Images have white backgrounds, matching the Phase 5 style; they are not transparent.

Move semantics
Effects are signed deltas in characterstats fields, never damage added to Strength.
Guard and other buffs target the user; attack debuffs target the opponent.
New healer moves target self or an ally. Healing is capped at maximum health.
New temporary buffs/debuffs last one turn. Cooldowns are measured in turns.
The current move table cannot store targets or durations: use move_rules.json.
Existing effect rows and original move values are unchanged.

Comparison semantics
compare lists directed class matchups, not a global ranking. Preserve the five
existing pairs. Added pairs give Spearman an edge over Assassin and a weakness
to Mage; Healer has an edge over Mage in a sustained-resource interpretation
and a weakness to Swordsman. These are proposed game-design rules, not proven
combat outcomes. Stats express class roles; no stat assignment alone guarantees
these outcomes without the application's comparison/combat formula.
Mana should matter to the Mage/Healer comparison; a physical-damage-only formula
will not represent these classes correctly. Review the PHP comparison code.
Equipment tradeoffs are deliberate: heavy armor slows, quick weapons hit less hard,
mana weapons cost mana, and some strong items have speed/health penalties.

AI disclosure
AI assisted in creating fictional data, matching the SQL schema, and generating
2D illustrations. Programmatic checks validate relationships/counts/lengths and
unchanged original data. No claims of tested gameplay balance or live UI integration.
