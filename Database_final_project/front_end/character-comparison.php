<?php
require 'db.php';

// Pull every character with its stats.
// The columns are renamed to match what the comparison script below expects.
$result = $conn->query("
    SELECT
        characters.ID AS id,
        characters.Name AS name,
        characters.Class AS class,
        characterstats.Health AS hp,
        characterstats.Mana AS mana,
        characterstats.Strength AS strength,
        characterstats.Defense AS defense,
        characterstats.Speed AS attackSpeed
    FROM characters
    JOIN characterstats ON characters.Stats = characterstats.Stat_ID
    ORDER BY characters.ID
");

$characters = [];

while ($row = $result->fetch_assoc()) {
    $characters[] = [
        "id"          => (int) $row["id"],
        "name"        => $row["name"],
        "class"       => $row["class"],
        "hp"          => (int) $row["hp"],
        "mana"        => (int) $row["mana"],
        "strength"    => (int) $row["strength"],
        "defense"     => (int) $row["defense"],
        "attackSpeed" => (int) $row["attackSpeed"],
        "agility"     => null   // the database has no agility stat
    ];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Character Comparison | Realm of Heroes</title>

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
        <section class="comparison-introduction">

            <h1>Character Comparison</h1>

            <p>
                Compare two characters from Realm of Heroes.
                Examine their classes and statistics to see how
                their attributes differ.
            </p>

        </section>


        <!-- CHARACTER SELECTION -->
        <section class="character-comparison">

            <h2>Select Characters</h2>

            <div class="comparison-selectors">

                <div class="comparison-character-select">

                    <h3>Character 1</h3>

                    <label for="character-one">Choose Character</label>

                    <select id="character-one">
                        <option value="">Select a character</option>
                    </select>

                    <div id="character-one-information" class="comparison-character-information">
                        <p>No character selected.</p>
                    </div>

                </div>


                <div class="comparison-divider">
                    <span>VS</span>
                </div>


                <div class="comparison-character-select">

                    <h3>Character 2</h3>

                    <label for="character-two">Choose Character</label>

                    <select id="character-two">
                        <option value="">Select a character</option>
                    </select>

                    <div id="character-two-information" class="comparison-character-information">
                        <p>No character selected.</p>
                    </div>

                </div>

            </div>

        </section>


        <!-- STAT COMPARISON -->
        <section class="comparison-statistics">

            <h2>Statistics Comparison</h2>

            <p>
                Compare the base statistics of your selected characters.
            </p>

            <div class="comparison-table-container">

                <table class="comparison-table">

                    <thead>

                        <tr>
                            <th>Statistic</th>
                            <th id="character-one-name">Character 1</th>
                            <th id="character-two-name">Character 2</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <th>HP</th>
                            <td id="one-hp">—</td>
                            <td id="two-hp">—</td>
                        </tr>

                        <tr>
                            <th>Mana</th>
                            <td id="one-mana">—</td>
                            <td id="two-mana">—</td>
                        </tr>

                        <tr>
                            <th>Strength</th>
                            <td id="one-strength">—</td>
                            <td id="two-strength">—</td>
                        </tr>

                        <tr>
                            <th>Defense</th>
                            <td id="one-defense">—</td>
                            <td id="two-defense">—</td>
                        </tr>

                        <tr>
                            <th>Attack Speed</th>
                            <td id="one-attack-speed">—</td>
                            <td id="two-attack-speed">—</td>
                        </tr>

                        <tr>
                            <th>Agility</th>
                            <td id="one-agility">—</td>
                            <td id="two-agility">—</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- COMPARISON SUMMARY -->
        <section class="comparison-summary">

            <h2>Comparison Summary</h2>

            <div id="comparison-summary-content">

                <p>
                    Select two characters to see a comparison
                    of their statistics.
                </p>

            </div>

        </section>


        <!-- RESET BUTTON -->
        <button type="button" id="clear-comparison" class="clear-comparison-button">
            Clear Comparison
        </button>

    </main>

</div>


<!-- CHARACTER DATA (FROM THE DATABASE) AND COMPARISON FUNCTIONALITY -->
<script>

// CHARACTER DATA
// Loaded from the database by the PHP at the top of this page.
const characters = <?= json_encode($characters, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;


// GET PAGE ELEMENTS

const characterOneSelect = document.getElementById("character-one");
const characterTwoSelect = document.getElementById("character-two");


// POPULATE BOTH CHARACTER DROPDOWNS

characters.forEach(character => {

    const optionOne = document.createElement("option");

    optionOne.value = character.id;
    optionOne.textContent = `${character.name} (${character.class})`;

    characterOneSelect.appendChild(optionOne);


    const optionTwo = document.createElement("option");

    optionTwo.value = character.id;
    optionTwo.textContent = `${character.name} (${character.class})`;

    characterTwoSelect.appendChild(optionTwo);

});


// DISPLAY CHARACTER INFORMATION

function displayCharacter(elementId, character) {

    const container = document.getElementById(elementId);

    if (!character) {

        container.innerHTML = "<p>No character selected.</p>";

        return;

    }

    container.innerHTML = `
        <h3>${character.name}</h3>
        <p>Class: ${character.class}</p>
    `;

}


// UPDATE THE COMPARISON TABLE

function updateComparison() {

    const characterOne = characters.find(
        character => character.id == characterOneSelect.value
    );

    const characterTwo = characters.find(
        character => character.id == characterTwoSelect.value
    );


    // UPDATE CHARACTER INFORMATION

    displayCharacter("character-one-information", characterOne);

    displayCharacter("character-two-information", characterTwo);


    // UPDATE TABLE HEADINGS

    document.getElementById("character-one-name").textContent =
        characterOne ? characterOne.name : "Character 1";

    document.getElementById("character-two-name").textContent =
        characterTwo ? characterTwo.name : "Character 2";


    // STAT DEFINITIONS

    const stats = [
        { key: "hp", label: "hp" },
        { key: "mana", label: "mana" },
        { key: "strength", label: "strength" },
        { key: "defense", label: "defense" },
        { key: "attackSpeed", label: "attack-speed" },
        { key: "agility", label: "agility" }
    ];


    // UPDATE STAT VALUES

    stats.forEach(stat => {

        document.getElementById(`one-${stat.label}`).textContent =
            characterOne ? (characterOne[stat.key] ?? "—") : "—";

        document.getElementById(`two-${stat.label}`).textContent =
            characterTwo ? (characterTwo[stat.key] ?? "—") : "—";

    });


    // UPDATE COMPARISON SUMMARY

    updateSummary(characterOne, characterTwo);

}


// GENERATE COMPARISON SUMMARY

function updateSummary(characterOne, characterTwo) {

    const summary = document.getElementById("comparison-summary-content");

    if (!characterOne || !characterTwo) {

        summary.innerHTML = `
            <p>
                Select two characters to see a comparison
                of their statistics.
            </p>
        `;

        return;

    }


    if (characterOne.id === characterTwo.id) {

        summary.innerHTML = `
            <p>Please select two different characters to compare.</p>
        `;

        return;

    }


    const stats = [
        { key: "hp", name: "HP" },
        { key: "mana", name: "Mana" },
        { key: "strength", name: "Strength" },
        { key: "defense", name: "Defense" },
        { key: "attackSpeed", name: "Attack Speed" },
        { key: "agility", name: "Agility" }
    ];


    let characterOneAdvantages = [];
    let characterTwoAdvantages = [];


    stats.forEach(stat => {

        const valueOne = characterOne[stat.key];
        const valueTwo = characterTwo[stat.key];

        if (valueOne > valueTwo) {

            characterOneAdvantages.push(stat.name);

        } else if (valueTwo > valueOne) {

            characterTwoAdvantages.push(stat.name);

        }

    });


    summary.innerHTML = `

        <div class="summary-character">

            <h3>${characterOne.name}</h3>

            <p>
                Higher statistics:
                ${characterOneAdvantages.length > 0
                    ? characterOneAdvantages.join(", ")
                    : "None"}
            </p>

        </div>


        <div class="summary-character">

            <h3>${characterTwo.name}</h3>

            <p>
                Higher statistics:
                ${characterTwoAdvantages.length > 0
                    ? characterTwoAdvantages.join(", ")
                    : "None"}
            </p>

        </div>

    `;

}


// CHARACTER SELECTION EVENTS

characterOneSelect.addEventListener("change", updateComparison);

characterTwoSelect.addEventListener("change", updateComparison);


// CLEAR COMPARISON

document.getElementById("clear-comparison").addEventListener("click", () => {

    characterOneSelect.value = "";
    characterTwoSelect.value = "";

    updateComparison();

});


// INITIAL PAGE STATE

updateComparison();

</script>

</body>
</html>