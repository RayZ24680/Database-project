<?php
require 'db.php';

$summarySql = "
    SELECT
        (SELECT COUNT(*) FROM characters) AS total_characters,
        (SELECT COUNT(*) FROM weapons) AS total_weapons,
        (SELECT COUNT(*) FROM armor) AS total_armor,
        (SELECT COUNT(*) FROM items) AS total_items,
        (SELECT MIN(Health) FROM characterstats WHERE Stat_ID <= 20) AS min_hp,
        (SELECT MAX(Health) FROM characterstats WHERE Stat_ID <= 20) AS max_hp,
        (SELECT AVG(Health) FROM characterstats WHERE Stat_ID <= 20) AS avg_hp,
        (SELECT SUM(Price) FROM weapons) + (SELECT SUM(Price) FROM armor) + (SELECT SUM(Price) FROM items) AS total_catalog_value
";
$summaryResult = $conn->query($summarySql);
$summary = $summaryResult ? $summaryResult->fetch_assoc() : [];

$characters = [];
$charSql = "
    SELECT
        c.ID AS id,
        c.Name AS name,
        c.Class AS class,
        c.WeaponType AS weapon_type,
        c.Description AS description,
        c.Image AS image,
        cs.Health AS hp,
        cs.Mana AS mana,
        cs.Strength AS strength,
        cs.Defense AS defense,
        cs.Speed AS speed,
        cs.range AS attack_range,
        GROUP_CONCAT(DISTINCT uw.WeaponType ORDER BY uw.WeaponType SEPARATOR ',') AS usable_weapon_types
    FROM characters c
    INNER JOIN characterstats cs ON c.Stats = cs.Stat_ID
    LEFT JOIN usableweapons uw ON c.Class = uw.CharacterClass
    GROUP BY c.ID, c.Name, c.Class, c.WeaponType, c.Description, c.Image,
             cs.Health, cs.Mana, cs.Strength, cs.Defense, cs.Speed, cs.range
    ORDER BY c.Name ASC
";
$charResult = $conn->query($charSql);
if ($charResult) {
    while ($row = $charResult->fetch_assoc()) {
        $row['id'] = (int) $row['id'];
        $row['hp'] = (int) $row['hp'];
        $row['mana'] = (int) $row['mana'];
        $row['strength'] = (int) $row['strength'];
        $row['defense'] = (int) $row['defense'];
        $row['speed'] = (int) $row['speed'];
        $row['attack_range'] = (int) $row['attack_range'];
        $row['usable_weapon_types'] = $row['usable_weapon_types'] !== null && $row['usable_weapon_types'] !== ''
            ? explode(',', $row['usable_weapon_types'])
            : [$row['weapon_type']];
        $characters[] = $row;
    }
}

$weapons = [];
$wepSql = "
    SELECT
        w.Artifact_ID AS id,
        w.Name AS name,
        w.type AS weapon_type,
        w.Price AS price,
        w.Image AS image,
        ws.Durability AS durability,
        ws.Mana AS mana,
        ws.Knockback AS knockback,
        ws.AttackSpeed AS attack_speed,
        ws.Damage AS damage,
        ws.Parry AS parry
    FROM weapons w
    INNER JOIN weaponstats ws ON w.Stats = ws.Stat_ID
    ORDER BY w.Name ASC
";
$wepResult = $conn->query($wepSql);
if ($wepResult) {
    while ($row = $wepResult->fetch_assoc()) {
        $row['id'] = (int) $row['id'];
        $row['price'] = (int) $row['price'];
        $row['durability'] = (int) $row['durability'];
        $row['mana'] = (int) $row['mana'];
        $row['knockback'] = (int) $row['knockback'];
        $row['attack_speed'] = (int) $row['attack_speed'];
        $row['damage'] = (int) $row['damage'];
        $row['parry'] = (int) $row['parry'];
        $weapons[] = $row;
    }
}

$armors = [];
$armSql = "
    SELECT
        a.Artifact_ID AS id,
        a.Name AS name,
        a.Price AS price,
        a.Image AS image,
        ars.Durability AS durability,
        ars.Defense AS defense,
        ars.Thorns AS thorns,
        ars.ImpairMovement AS impair_movement
    FROM armor a
    INNER JOIN armorstats ars ON a.Stats = ars.Stat_ID
    ORDER BY a.Name ASC
";
$armResult = $conn->query($armSql);
if ($armResult) {
    while ($row = $armResult->fetch_assoc()) {
        $row['id'] = (int) $row['id'];
        $row['price'] = (int) $row['price'];
        $row['durability'] = (int) $row['durability'];
        $row['defense'] = (int) $row['defense'];
        $row['thorns'] = (int) $row['thorns'];
        $row['impair_movement'] = (int) $row['impair_movement'];
        $armors[] = $row;
    }
}

// 5. Fetch items + itemstats
$items = [];
$itmSql = "
    SELECT
        i.Artifact_ID AS id,
        i.Name AS name,
        i.Price AS price,
        i.Image AS image,
        ist.Durability AS durability,
        ist.Health AS health,
        ist.Damage AS damage,
        ist.Strength AS strength,
        ist.Speed AS speed,
        ist.Mana AS mana
    FROM items i
    INNER JOIN itemstats ist ON i.Stats = ist.Stat_ID
    ORDER BY i.Name ASC
";
$itmResult = $conn->query($itmSql);
if ($itmResult) {
    while ($row = $itmResult->fetch_assoc()) {
        $row['id'] = (int) $row['id'];
        $row['price'] = (int) $row['price'];
        $row['durability'] = (int) $row['durability'];
        $row['health'] = (int) $row['health'];
        $row['damage'] = (int) $row['damage'];
        $row['strength'] = (int) $row['strength'];
        $row['speed'] = (int) $row['speed'];
        $row['mana'] = (int) $row['mana'];
        $items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Character Builder | Realm of Heroes</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="website">

    <!-- TOP NAVIGATION -->
    <header class="top-bar">

        <div class="top-logo">
            <a href="index.php">
                <img src="assets/logos/roh-icon.png" alt="Realm of Heroes">
            </a>
        </div>

        <nav class="top-navigation">
            <a href="heroes.php">Heroes</a>
            <a href="weapons.php">Weapons</a>
            <a href="armor.php">Armor</a>
            <a href="items.php">Items</a>
            <a href="utilities.php">Utilities</a>
        </nav>

        <form class="search-bar" action="#" method="get">
            <input type="search" name="search" placeholder="Search Realm of Heroes...">
            <button type="submit">Search</button>
        </form>

    </header>


    <!-- LEFT SIDEBAR -->
    <aside class="sidebar">

        <div class="mini-logo">
            <a href="index.php">
                <img src="assets/logos/roh-simplified-logo.png" alt="Realm of Heroes">
            </a>
        </div>

        <nav>

            <a href="index.php">Main Page</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="#">Discord</a>
            <a href="beginners-guide.php">Beginners Guide</a>
            <a href="reviews.php">Reviews</a>


            <hr>

            <h3>Wiki</h3>

            <a href="heroes.php">Heroes</a>
            <a href="weapons.php">Weapons</a>
            <a href="armor.php">Armor</a>
            <a href="items.php">Items</a>

            <hr>

            <h3>Tools</h3>

            <a href="character-builder.php">Build Character</a>
            <a href="character-comparison.php">Character Comparison</a>
            <a href="artifact-comparison.php">Artifact Comparison Table</a>
            <a href="shop.php">Shop</a>

        </nav>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- INTRODUCTION -->
        <section class="builder-introduction">

            <h1>Character Builder</h1>

            <p>
                Create a character loadout by selecting a character,
                weapon, armor, and up to three items. Customize your equipment and
                see how it affects your character's statistics.
            </p>

            <p class="builder-db-summary">
                Roster: <strong><?= (int) ($summary['total_characters'] ?? 0) ?></strong> heroes |
                Equipment: <strong><?= (int) ($summary['total_weapons'] ?? 0) ?></strong> weapons,
                <strong><?= (int) ($summary['total_armor'] ?? 0) ?></strong> armors,
                <strong><?= (int) ($summary['total_items'] ?? 0) ?></strong> items |
                Hero HP: <strong><?= (int) ($summary['min_hp'] ?? 0) ?></strong> min /
                <strong><?= round((float) ($summary['avg_hp'] ?? 0), 1) ?></strong> avg /
                <strong><?= (int) ($summary['max_hp'] ?? 0) ?></strong> max |
                Full Catalog Value: <strong><?= (int) ($summary['total_catalog_value'] ?? 0) ?>g</strong>
            </p>

        </section>


        <!-- CHARACTER BUILDER -->
        <section class="character-builder">

            <!-- LEFT COLUMN: SELECTIONS -->
            <div class="builder-selections">


                <!-- CHARACTER SELECTION -->
                <div class="builder-section">

                    <h2>Character</h2>

                    <label for="character-select">
                        Select Character
                    </label>

                    <select id="character-select">

                        <option value="">
                            Choose a character
                        </option>

                    </select>

                    <div id="character-information" class="selected-equipment">

                        <p>Select a character to begin building.</p>

                    </div>

                </div>


                <!-- WEAPON SELECTION -->
                <div class="builder-section">

                    <h2>Weapon</h2>

                    <label for="weapon-select">
                        Select Weapon
                    </label>

                    <select id="weapon-select" disabled>

                        <option value="">
                            Select a character first
                        </option>

                    </select>

                    <div id="weapon-information" class="selected-equipment">

                        <p>No weapon selected.</p>

                    </div>

                </div>


                <!-- ARMOR SELECTION -->
                <div class="builder-section">

                    <h2>Armor</h2>

                    <label for="armor-select">
                        Select Armor
                    </label>

                    <select id="armor-select">

                        <option value="">
                            No armor selected
                        </option>

                    </select>

                    <div id="armor-information" class="selected-equipment">

                        <p>No armor selected.</p>

                    </div>

                </div>


                <!-- ITEM 1 SELECTION -->
                <div class="builder-section">

                    <h2>Item 1</h2>

                    <label for="item-select-1">
                        Select Item 1
                    </label>

                    <select id="item-select-1" class="item-select">

                        <option value="">
                            No item selected
                        </option>

                    </select>

                    <div id="item-information-1" class="selected-equipment">

                        <p>No item selected.</p>

                    </div>

                </div>


                <!-- ITEM 2 SELECTION -->
                <div class="builder-section">

                    <h2>Item 2</h2>

                    <label for="item-select-2">
                        Select Item 2
                    </label>

                    <select id="item-select-2" class="item-select">

                        <option value="">
                            No item selected
                        </option>

                    </select>

                    <div id="item-information-2" class="selected-equipment">

                        <p>No item selected.</p>

                    </div>

                </div>


                <!-- ITEM 3 SELECTION -->
                <div class="builder-section">

                    <h2>Item 3</h2>

                    <label for="item-select-3">
                        Select Item 3
                    </label>

                    <select id="item-select-3" class="item-select">

                        <option value="">
                            No item selected
                        </option>

                    </select>

                    <div id="item-information-3" class="selected-equipment">

                        <p>No item selected.</p>

                    </div>

                </div>


                <!-- CLEAR BUTTON -->
                <button type="button" id="clear-builder" class="clear-builder-button">
                    Clear Loadout
                </button>

            </div>


            <!-- RIGHT COLUMN: STATISTICS -->
            <div class="builder-statistics">

                <h2>Character Statistics</h2>

                <p class="statistics-description">
                    Select a character and equipment to see
                    your character's updated statistics.
                </p>


                <!-- BASE STATISTICS -->
                <div class="stat-group">

                    <h3>Base Statistics</h3>

                    <div class="stat-row">
                        <span>HP</span>
                        <span id="base-hp">—</span>
                    </div>

                    <div class="stat-row">
                        <span>Mana</span>
                        <span id="base-mana">—</span>
                    </div>

                    <div class="stat-row">
                        <span>Strength</span>
                        <span id="base-strength">—</span>
                    </div>

                    <div class="stat-row">
                        <span>Defense</span>
                        <span id="base-defense">—</span>
                    </div>

                    <div class="stat-row">
                        <span>Attack Speed</span>
                        <span id="base-attack-speed">—</span>
                    </div>

                    <div class="stat-row">
                        <span>Agility</span>
                        <span id="base-agility">—</span>
                    </div>

                </div>


                <!-- FINAL STATISTICS -->
                <div class="stat-group final-stat-group">

                    <h3>Final Statistics</h3>

                    <div class="stat-row">
                        <span>HP</span>
                        <strong id="final-hp">—</strong>
                    </div>

                    <div class="stat-row">
                        <span>Mana</span>
                        <strong id="final-mana">—</strong>
                    </div>

                    <div class="stat-row">
                        <span>Strength</span>
                        <strong id="final-strength">—</strong>
                    </div>

                    <div class="stat-row">
                        <span>Defense</span>
                        <strong id="final-defense">—</strong>
                    </div>

                    <div class="stat-row">
                        <span>Attack Speed</span>
                        <strong id="final-attack-speed">—</strong>
                    </div>

                    <div class="stat-row">
                        <span>Agility</span>
                        <strong id="final-agility">—</strong>
                    </div>

                </div>


                <p class="durability-note">
                    Equipment durability is displayed separately
                    and does not contribute to character statistics.
                </p>

            </div>

        </section>

    </main>

</div>


<script>

const characters = <?= json_encode($characters, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const weapons = <?= json_encode($weapons, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const armors = <?= json_encode($armors, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const items = <?= json_encode($items, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

const characterSelect = document.getElementById("character-select");
const weaponSelect = document.getElementById("weapon-select");
const armorSelect = document.getElementById("armor-select");
const itemSelects = [
    document.getElementById("item-select-1"),
    document.getElementById("item-select-2"),
    document.getElementById("item-select-3")
];

// POPULATE CHARACTER DROPDOWN
characters.forEach(character => {
    const option = document.createElement("option");
    option.value = character.id;
    option.textContent = `${character.name} (${character.class})`;
    characterSelect.appendChild(option);
});

// POPULATE ARMOR DROPDOWN
armors.forEach(armor => {
    const option = document.createElement("option");
    option.value = armor.id;
    option.textContent = `${armor.name} (${armor.price}g)`;
    armorSelect.appendChild(option);
});

// POPULATE ALL THREE ITEM DROPDOWNS
itemSelects.forEach(selectEl => {
    items.forEach(item => {
        const option = document.createElement("option");
        option.value = item.id;
        option.textContent = `${item.name} (${item.price}g)`;
        selectEl.appendChild(option);
    });
});

function displayEquipment(elementId, equipment, type) {
    const container = document.getElementById(elementId);
    container.replaceChildren();

    if (!equipment) {
        const message = document.createElement("p");
        message.textContent = "No equipment selected.";
        container.appendChild(message);
        return;
    }

    const name = document.createElement("p");
    const boldName = document.createElement("strong");
    boldName.textContent = equipment.name;
    name.appendChild(boldName);
    container.appendChild(name);

    let attributes = [];
    if (type === "weapon") {
        attributes = [
            ["Type", equipment.weapon_type],
            ["Durability", equipment.durability],
            ["Damage", equipment.damage],
            ["Attack Speed", equipment.attack_speed],
            ["Mana", equipment.mana],
            ["Knockback", equipment.knockback],
            ["Parry", equipment.parry]
        ];
    } else if (type === "armor") {
        attributes = [
            ["Durability", equipment.durability],
            ["Defense", equipment.defense],
            ["Thorns", equipment.thorns],
            ["Impair Movement", equipment.impair_movement]
        ];
    } else if (type === "item") {
        attributes = [
            ["Durability", equipment.durability],
            ["Health", equipment.health],
            ["Damage", equipment.damage],
            ["Strength", equipment.strength],
            ["Speed", equipment.speed],
            ["Mana", equipment.mana]
        ];
    }

    attributes.forEach(([label, value]) => {
        const paragraph = document.createElement("p");
        paragraph.textContent = `${label}: ${value}`;
        container.appendChild(paragraph);
    });
}

function displayCharacter(character) {
    const container = document.getElementById("character-information");
    container.replaceChildren();

    if (!character) {
        const message = document.createElement("p");
        message.textContent = "Select a character to begin building.";
        container.appendChild(message);
        return;
    }

    const name = document.createElement("p");
    const boldName = document.createElement("strong");
    boldName.textContent = character.name;
    name.appendChild(boldName);
    container.appendChild(name);

    const classInfo = document.createElement("p");
    classInfo.textContent = `Class: ${character.class} | Usable Weapons: ${character.usable_weapon_types.join(", ")}`;
    container.appendChild(classInfo);

    if (character.description) {
        const desc = document.createElement("p");
        desc.textContent = character.description;
        container.appendChild(desc);
    }
}

function updateWeaponOptions() {
    const character = characters.find(c => c.id === Number(characterSelect.value));
    weaponSelect.replaceChildren();

    if (!character) {
        weaponSelect.disabled = true;
        const option = document.createElement("option");
        option.value = "";
        option.textContent = "Select a character first";
        weaponSelect.appendChild(option);
        return;
    }

    weaponSelect.disabled = false;

    const defaultOption = document.createElement("option");
    defaultOption.value = "";
    defaultOption.textContent = "No weapon selected";
    weaponSelect.appendChild(defaultOption);

    const compatibleWeapons = weapons.filter(w =>
        character.usable_weapon_types.includes(w.weapon_type)
    );

    compatibleWeapons.forEach(weapon => {
        const option = document.createElement("option");
        option.value = weapon.id;
        option.textContent = `${weapon.name} (${weapon.weapon_type}, ${weapon.price}g)`;
        weaponSelect.appendChild(option);
    });
}

function getSelectedItems() {
    return itemSelects.map(selectEl =>
        items.find(i => i.id === Number(selectEl.value)) || null
    );
}

function sumItemStat(selectedItems, statKey) {
    return selectedItems.reduce((sum, itm) => sum + (itm?.[statKey] || 0), 0);
}

function updateStatistics() {
    const character = characters.find(c => c.id === Number(characterSelect.value));
    const weapon = weapons.find(w => w.id === Number(weaponSelect.value));
    const armor = armors.find(a => a.id === Number(armorSelect.value));
    const selectedItems = getSelectedItems();

    const statIds = ["hp", "mana", "strength", "defense", "attack-speed", "agility"];

    if (!character) {
        statIds.forEach(id => {
            document.getElementById(`base-${id}`).textContent = "—";
            document.getElementById(`final-${id}`).textContent = "—";
        });
        return;
    }

    const totalItemHealth = sumItemStat(selectedItems, "health");
    const totalItemMana = sumItemStat(selectedItems, "mana");
    const totalItemStrength = sumItemStat(selectedItems, "strength");
    const totalItemDamage = sumItemStat(selectedItems, "damage");
    const totalItemSpeed = sumItemStat(selectedItems, "speed");

    // Base stats from characterstats
    document.getElementById("base-hp").textContent = character.hp;
    document.getElementById("base-mana").textContent = character.mana;
    document.getElementById("base-strength").textContent = character.strength;
    document.getElementById("base-defense").textContent = character.defense;
    document.getElementById("base-attack-speed").textContent = character.speed;
    document.getElementById("base-agility").textContent = character.speed;

    const finalStats = {
        hp: character.hp + totalItemHealth,
        mana: character.mana + (weapon?.mana || 0) + totalItemMana,
        strength: character.strength + (weapon?.damage || 0) + totalItemStrength + totalItemDamage,
        defense: character.defense + (armor?.defense || 0),
        attackSpeed: character.speed + (weapon?.attack_speed || 0) + totalItemSpeed,
        agility: Math.max(0, character.speed + totalItemSpeed - (armor?.impair_movement || 0))
    };

    document.getElementById("final-hp").textContent = finalStats.hp;
    document.getElementById("final-mana").textContent = finalStats.mana;
    document.getElementById("final-strength").textContent = finalStats.strength;
    document.getElementById("final-defense").textContent = finalStats.defense;
    document.getElementById("final-attack-speed").textContent = finalStats.attackSpeed;
    document.getElementById("final-agility").textContent = finalStats.agility;
}

characterSelect.addEventListener("change", () => {
    const character = characters.find(c => c.id === Number(characterSelect.value));
    updateWeaponOptions();
    displayEquipment("weapon-information", null, "weapon");
    displayCharacter(character);
    updateStatistics();
});

weaponSelect.addEventListener("change", () => {
    const weapon = weapons.find(w => w.id === Number(weaponSelect.value));
    displayEquipment("weapon-information", weapon, "weapon");
    updateStatistics();
});

armorSelect.addEventListener("change", () => {
    const armor = armors.find(a => a.id === Number(armorSelect.value));
    displayEquipment("armor-information", armor, "armor");
    updateStatistics();
});

itemSelects.forEach((selectEl, index) => {
    selectEl.addEventListener("change", () => {
        const item = items.find(i => i.id === Number(selectEl.value));
        displayEquipment(`item-information-${index + 1}`, item, "item");
        updateStatistics();
    });
});

document.getElementById("clear-builder").addEventListener("click", () => {
    characterSelect.value = "";
    weaponSelect.replaceChildren();
    const defaultOption = document.createElement("option");
    defaultOption.value = "";
    defaultOption.textContent = "Select a character first";
    weaponSelect.appendChild(defaultOption);
    weaponSelect.disabled = true;

    armorSelect.value = "";
    itemSelects.forEach((selectEl, index) => {
        selectEl.value = "";
        displayEquipment(`item-information-${index + 1}`, null, "item");
    });

    displayCharacter(null);
    displayEquipment("weapon-information", null, "weapon");
    displayEquipment("armor-information", null, "armor");
    updateStatistics();
});

updateStatistics();
</script>

</body>
</html>