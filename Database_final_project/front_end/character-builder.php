<?php
require 'db.php';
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
                weapon, armor, and item. Customize your equipment and
                see how it affects your character's statistics.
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


                <!-- ITEM SELECTION -->
                <div class="builder-section">

                    <h2>Item</h2>

                    <label for="item-select">
                        Select Item
                    </label>

                    <select id="item-select">

                        <option value="">
                            No item selected
                        </option>

                    </select>

                    <div id="item-information" class="selected-equipment">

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


<!-- JAVASCRIPT -->
<script>

// ========================================
// TEMPORARY SAMPLE DATA
// These examples will eventually be replaced
// with information retrieved from the database.
// ========================================


// CHARACTERS

const characters = [

    {
        id: 1,
        name: "Joe",
        class: "Mage",

        hp: 100,
        mana: 100,
        strength: 20,
        defense: 40,
        attackSpeed: 30,
        agility: 50
    },

    {
        id: 2,
        name: "Mike",
        class: "Mage",

        hp: 120,
        mana: 80,
        strength: 30,
        defense: 20,
        attackSpeed: 40,
        agility: 60
    },

    {
        id: 3,
        name: "Alex",
        class: "Warrior",

        hp: 150,
        mana: 40,
        strength: 80,
        defense: 80,
        attackSpeed: 40,
        agility: 30
    }

];


// WEAPONS

const weapons = [

    {
        id: 1,
        name: "Example Staff",
        class: "Mage",

        durability: 100,
        attackPower: 15,
        attackSpeed: 10,
        defense: 0
    },

    {
        id: 2,
        name: "Example Sword",
        class: "Warrior",

        durability: 100,
        attackPower: 25,
        attackSpeed: 5,
        defense: 5
    },

    {
        id: 3,
        name: "Example Dagger",
        class: "Mage",

        durability: 80,
        attackPower: 10,
        attackSpeed: 20,
        defense: 0
    }

];


// ARMOR

const armors = [

    {
        id: 1,
        name: "Example Robe",

        durability: 80,
        attackPower: 0,
        attackSpeed: 0,
        defense: 40
    },

    {
        id: 2,
        name: "Example Plate Armor",

        durability: 120,
        attackPower: 0,
        attackSpeed: 0,
        defense: 60
    }

];


// ITEMS

const items = [

    {
        id: 1,
        name: "Example Ring",

        durability: 50,
        attackPower: 5,
        attackSpeed: 5,
        defense: 5
    },

    {
        id: 2,
        name: "Example Amulet",

        durability: 60,
        attackPower: 10,
        attackSpeed: 0,
        defense: 10
    }

];


// ========================================
// PAGE ELEMENTS
// ========================================

const characterSelect = document.getElementById("character-select");
const weaponSelect = document.getElementById("weapon-select");
const armorSelect = document.getElementById("armor-select");
const itemSelect = document.getElementById("item-select");


// ========================================
// POPULATE DROPDOWNS
// ========================================


// CHARACTER DROPDOWN

characters.forEach(character => {

    const option = document.createElement("option");

    option.value = character.id;
    option.textContent = `${character.name} (${character.class})`;

    characterSelect.appendChild(option);

});


// ARMOR DROPDOWN

armors.forEach(armor => {

    const option = document.createElement("option");

    option.value = armor.id;
    option.textContent = armor.name;

    armorSelect.appendChild(option);

});


// ITEM DROPDOWN

items.forEach(item => {

    const option = document.createElement("option");

    option.value = item.id;
    option.textContent = item.name;

    itemSelect.appendChild(option);

});


// ========================================
// DISPLAY SELECTED EQUIPMENT
// ========================================

function displayEquipment(elementId, equipment) {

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


    const attributes = [

        ["Durability", equipment.durability],
        ["Attack Power", equipment.attackPower],
        ["Attack Speed", equipment.attackSpeed],
        ["Defense", equipment.defense]

    ];

    attributes.forEach(([label, value]) => {

        const paragraph = document.createElement("p");

        paragraph.textContent = `${label}: ${value}`;

        container.appendChild(paragraph);

    });

}


// ========================================
// DISPLAY CHARACTER INFORMATION
// ========================================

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

    classInfo.textContent = `Class: ${character.class}`;

    container.appendChild(classInfo);

}


// ========================================
// FILTER WEAPONS BY CHARACTER CLASS
// ========================================

function updateWeaponOptions() {

    const character = characters.find(
        character => character.id == characterSelect.value
    );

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


    const compatibleWeapons = weapons.filter(
        weapon => weapon.class === character.class
    );


    compatibleWeapons.forEach(weapon => {

        const option = document.createElement("option");

        option.value = weapon.id;
        option.textContent = weapon.name;

        weaponSelect.appendChild(option);

    });

}


// ========================================
// CALCULATE FINAL STATISTICS
// ========================================

function updateStatistics() {

    const character = characters.find(
        character => character.id == characterSelect.value
    );

    const weapon = weapons.find(
        weapon => weapon.id == weaponSelect.value
    );

    const armor = armors.find(
        armor => armor.id == armorSelect.value
    );

    const item = items.find(
        item => item.id == itemSelect.value
    );


    const stats = [
        "hp",
        "mana",
        "strength",
        "defense",
        "attackSpeed",
        "agility"
    ];


    // NO CHARACTER SELECTED

    if (!character) {

        stats.forEach(stat => {

            const displayName = stat.replace(
                /[A-Z]/g,
                letter => "-" + letter.toLowerCase()
            );

            document.getElementById(`base-${displayName}`).textContent = "—";
            document.getElementById(`final-${displayName}`).textContent = "—";

        });

        return;

    }


    // DISPLAY BASE STATISTICS

    document.getElementById("base-hp").textContent = character.hp;
    document.getElementById("base-mana").textContent = character.mana;
    document.getElementById("base-strength").textContent = character.strength;
    document.getElementById("base-defense").textContent = character.defense;
    document.getElementById("base-attack-speed").textContent = character.attackSpeed;
    document.getElementById("base-agility").textContent = character.agility;


    // CALCULATE FINAL STATISTICS
    // Attack Power adds to Strength.
    // Defense adds to Defense.
    // Attack Speed adds to Attack Speed.
    // HP, Mana, and Agility remain unchanged for now.

    const finalStats = {

        hp: character.hp,

        mana: character.mana,

        strength:
            character.strength
            + (weapon?.attackPower || 0)
            + (armor?.attackPower || 0)
            + (item?.attackPower || 0),

        defense:
            character.defense
            + (weapon?.defense || 0)
            + (armor?.defense || 0)
            + (item?.defense || 0),

        attackSpeed:
            character.attackSpeed
            + (weapon?.attackSpeed || 0)
            + (armor?.attackSpeed || 0)
            + (item?.attackSpeed || 0),

        agility: character.agility

    };


    // DISPLAY FINAL STATISTICS

    document.getElementById("final-hp").textContent = finalStats.hp;
    document.getElementById("final-mana").textContent = finalStats.mana;
    document.getElementById("final-strength").textContent = finalStats.strength;
    document.getElementById("final-defense").textContent = finalStats.defense;
    document.getElementById("final-attack-speed").textContent = finalStats.attackSpeed;
    document.getElementById("final-agility").textContent = finalStats.agility;

}


// ========================================
// CHARACTER SELECTION
// ========================================

characterSelect.addEventListener("change", () => {

    const character = characters.find(
        character => character.id == characterSelect.value
    );

    updateWeaponOptions();

    // Reset previous weapon when changing characters.
    displayEquipment("weapon-information", null);

    displayCharacter(character);

    updateStatistics();

});


// ========================================
// WEAPON SELECTION
// ========================================

weaponSelect.addEventListener("change", () => {

    const weapon = weapons.find(
        weapon => weapon.id == weaponSelect.value
    );

    displayEquipment("weapon-information", weapon);

    updateStatistics();

});


// ========================================
// ARMOR SELECTION
// ========================================

armorSelect.addEventListener("change", () => {

    const armor = armors.find(
        armor => armor.id == armorSelect.value
    );

    displayEquipment("armor-information", armor);

    updateStatistics();

});


// ========================================
// ITEM SELECTION
// ========================================

itemSelect.addEventListener("change", () => {

    const item = items.find(
        item => item.id == itemSelect.value
    );

    displayEquipment("item-information", item);

    updateStatistics();

});


// ========================================
// CLEAR LOADOUT
// ========================================

document.getElementById("clear-builder").addEventListener("click", () => {

    characterSelect.value = "";

    weaponSelect.replaceChildren();

    const defaultOption = document.createElement("option");

    defaultOption.value = "";
    defaultOption.textContent = "Select a character first";

    weaponSelect.appendChild(defaultOption);

    weaponSelect.disabled = true;

    armorSelect.value = "";
    itemSelect.value = "";

    displayCharacter(null);

    displayEquipment("weapon-information", null);
    displayEquipment("armor-information", null);
    displayEquipment("item-information", null);

    updateStatistics();

});


// ========================================
// INITIAL PAGE STATE
// ========================================

updateStatistics();

</script>

</body>
</html>
