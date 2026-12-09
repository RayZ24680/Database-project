<?php
require 'db.php';

// Pull every weapon, armor, and item with its stats in one query.
// The columns are renamed to match what the comparison script below expects.
$result = $conn->query("
    SELECT
        weapons.Artifact_ID AS id,
        weapons.Name AS name,
        'Weapon' AS category,
        (SELECT GROUP_CONCAT(DISTINCT usableweapons.CharacterClass
                             ORDER BY usableweapons.CharacterClass SEPARATOR ', ')
            FROM usableweapons
            WHERE usableweapons.WeaponType = weapons.type) AS class,
        weaponstats.Durability AS durability,
        weaponstats.Damage AS attackPower,
        weaponstats.AttackSpeed AS attackSpeed,
        weaponstats.Parry AS defense
    FROM weapons JOIN weaponstats ON weapons.Stats = weaponstats.Stat_ID

    UNION ALL

    SELECT
        armor.Artifact_ID,
        armor.Name,
        'Armor',
        NULL,
        armorstats.Durability,
        0,
        0,
        armorstats.Defense
    FROM armor JOIN armorstats ON armor.Stats = armorstats.Stat_ID

    UNION ALL

    SELECT
        items.Artifact_ID,
        items.Name,
        'Item',
        NULL,
        itemstats.Durability,
        itemstats.Damage,
        itemstats.Speed,
        0
    FROM items JOIN itemstats ON items.Stats = itemstats.Stat_ID

    ORDER BY id
");

$artifacts = [];

while ($row = $result->fetch_assoc()) {
    $artifacts[] = [
        "id"          => (int) $row["id"],
        "name"        => $row["name"],
        "category"    => $row["category"],
        "durability"  => (int) $row["durability"],
        "attackPower" => (int) $row["attackPower"],
        "attackSpeed" => (int) $row["attackSpeed"],
        "defense"     => (int) $row["defense"],
        "class"       => $row["class"] ?? "N/A"   // only weapons have a class
    ];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Artifact Comparison | Realm of Heroes</title>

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
        <section class="artifact-comparison-introduction">

            <h1>Artifact Comparison Table</h1>

            <p>
                Compare two artifacts from Realm of Heroes.
                Examine their attributes, class requirements,
                and statistics to see how they differ.
            </p>

        </section>


        <!-- ARTIFACT SELECTION -->
        <section class="artifact-comparison-selection">

            <h2>Select Artifacts</h2>

            <div class="artifact-comparison-selectors">

                <!-- FIRST ARTIFACT -->
                <div class="artifact-select-card">

                    <h3>Artifact 1</h3>

                    <label for="artifact-one">
                        Choose Artifact
                    </label>

                    <select id="artifact-one">

                        <option value="">
                            Select an artifact
                        </option>

                    </select>

                    <div id="artifact-one-information" class="artifact-selected-information">

                        <p>No artifact selected.</p>

                    </div>

                </div>


                <!-- VS -->
                <div class="artifact-comparison-divider">
                    <span>VS</span>
                </div>


                <!-- SECOND ARTIFACT -->
                <div class="artifact-select-card">

                    <h3>Artifact 2</h3>

                    <label for="artifact-two">
                        Choose Artifact
                    </label>

                    <select id="artifact-two">

                        <option value="">
                            Select an artifact
                        </option>

                    </select>

                    <div id="artifact-two-information" class="artifact-selected-information">

                        <p>No artifact selected.</p>

                    </div>

                </div>

            </div>

        </section>


        <!-- STATISTICS COMPARISON -->
        <section class="artifact-comparison-statistics">

            <h2>Statistics Comparison</h2>

            <p>
                Compare the attributes and class requirements
                of your selected artifacts.
            </p>

            <div class="artifact-comparison-table-container">

                <table class="artifact-comparison-table">

                    <thead>

                        <tr>

                            <th>Attribute</th>

                            <th id="artifact-one-name">
                                Artifact 1
                            </th>

                            <th id="artifact-two-name">
                                Artifact 2
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <th>Durability</th>
                            <td id="one-durability">—</td>
                            <td id="two-durability">—</td>
                        </tr>

                        <tr>
                            <th>Attack Power</th>
                            <td id="one-attack-power">—</td>
                            <td id="two-attack-power">—</td>
                        </tr>

                        <tr>
                            <th>Attack Speed</th>
                            <td id="one-attack-speed">—</td>
                            <td id="two-attack-speed">—</td>
                        </tr>

                        <tr>
                            <th>Defense</th>
                            <td id="one-defense">—</td>
                            <td id="two-defense">—</td>
                        </tr>

                        <tr>
                            <th>Class</th>
                            <td id="one-class">—</td>
                            <td id="two-class">—</td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <p class="artifact-comparison-legend">
                Higher numerical statistics are highlighted in gold.
            </p>

        </section>


        <!-- COMPARISON SUMMARY -->
        <section class="artifact-comparison-summary">

            <h2>Comparison Summary</h2>

            <div id="artifact-summary-content">

                <p>
                    Select two artifacts to see which has
                    higher statistics.
                </p>

            </div>

        </section>


        <!-- CLEAR BUTTON -->
        <button
            type="button"
            id="clear-artifact-comparison"
            class="clear-artifact-comparison-button">

            Clear Comparison

        </button>

    </main>

</div>


<!-- JAVASCRIPT -->
<script>


// ========================================
// ARTIFACT DATA
// Loaded from the database by the PHP
// at the top of this page.
// ========================================

const artifacts = <?= json_encode($artifacts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;


// ========================================
// PAGE ELEMENTS
// ========================================

const artifactOneSelect = document.getElementById("artifact-one");

const artifactTwoSelect = document.getElementById("artifact-two");


// ========================================
// POPULATE ARTIFACT DROPDOWNS
// ========================================

artifacts.forEach(artifact => {

    const optionOne = document.createElement("option");

    optionOne.value = artifact.id;

    optionOne.textContent =
        `${artifact.name} (${artifact.category})`;

    artifactOneSelect.appendChild(optionOne);


    const optionTwo = document.createElement("option");

    optionTwo.value = artifact.id;

    optionTwo.textContent =
        `${artifact.name} (${artifact.category})`;

    artifactTwoSelect.appendChild(optionTwo);

});


// ========================================
// DISPLAY SELECTED ARTIFACT
// ========================================

function displayArtifact(elementId, artifact) {

    const container = document.getElementById(elementId);

    container.replaceChildren();

    if (!artifact) {

        const message = document.createElement("p");

        message.textContent = "No artifact selected.";

        container.appendChild(message);

        return;

    }

    const name = document.createElement("p");

    const boldName = document.createElement("strong");

    boldName.textContent = artifact.name;

    name.appendChild(boldName);

    container.appendChild(name);


    const category = document.createElement("p");

    category.textContent = `Category: ${artifact.category}`;

    container.appendChild(category);


    const classInfo = document.createElement("p");

    classInfo.textContent = `Class: ${artifact.class}`;

    container.appendChild(classInfo);

}


// ========================================
// COMPARE NUMERICAL STATISTICS
// ========================================

function compareStat(statName, valueOne, valueTwo) {

    const cellOne = document.getElementById(`one-${statName}`);

    const cellTwo = document.getElementById(`two-${statName}`);


    // RESET PREVIOUS HIGHLIGHTING

    cellOne.classList.remove("higher-artifact-stat");

    cellTwo.classList.remove("higher-artifact-stat");


    // DISPLAY VALUES

    cellOne.textContent = valueOne ?? "—";

    cellTwo.textContent = valueTwo ?? "—";


    // HIGHLIGHT THE HIGHER VALUE

    if (valueOne > valueTwo) {

        cellOne.classList.add("higher-artifact-stat");

    }

    else if (valueTwo > valueOne) {

        cellTwo.classList.add("higher-artifact-stat");

    }

}


// ========================================
// UPDATE COMPARISON
// ========================================

function updateArtifactComparison() {

    const artifactOne = artifacts.find(
        artifact => artifact.id == artifactOneSelect.value
    );

    const artifactTwo = artifacts.find(
        artifact => artifact.id == artifactTwoSelect.value
    );


    // DISPLAY ARTIFACT INFORMATION

    displayArtifact(
        "artifact-one-information",
        artifactOne
    );

    displayArtifact(
        "artifact-two-information",
        artifactTwo
    );


    // UPDATE TABLE HEADINGS

    document.getElementById("artifact-one-name").textContent =
        artifactOne ? artifactOne.name : "Artifact 1";

    document.getElementById("artifact-two-name").textContent =
        artifactTwo ? artifactTwo.name : "Artifact 2";


    // RESET TABLE IF BOTH ARTIFACTS ARE NOT SELECTED

    if (!artifactOne || !artifactTwo) {

        const stats = [
            "durability",
            "attack-power",
            "attack-speed",
            "defense"
        ];

        stats.forEach(stat => {

            document.getElementById(`one-${stat}`).textContent = "—";

            document.getElementById(`two-${stat}`).textContent = "—";

            document.getElementById(`one-${stat}`).classList.remove("higher-artifact-stat");

            document.getElementById(`two-${stat}`).classList.remove("higher-artifact-stat");

        });

        document.getElementById("one-class").textContent =
            artifactOne ? artifactOne.class : "—";

        document.getElementById("two-class").textContent =
            artifactTwo ? artifactTwo.class : "—";

        updateArtifactSummary(null, null);

        return;

    }


    // COMPARE DURABILITY

    compareStat(
        "durability",
        artifactOne.durability,
        artifactTwo.durability
    );


    // COMPARE ATTACK POWER

    compareStat(
        "attack-power",
        artifactOne.attackPower,
        artifactTwo.attackPower
    );


    // COMPARE ATTACK SPEED

    compareStat(
        "attack-speed",
        artifactOne.attackSpeed,
        artifactTwo.attackSpeed
    );


    // COMPARE DEFENSE

    compareStat(
        "defense",
        artifactOne.defense,
        artifactTwo.defense
    );


    // DISPLAY CLASS REQUIREMENTS

    document.getElementById("one-class").textContent =
        artifactOne.class || "N/A";

    document.getElementById("two-class").textContent =
        artifactTwo.class || "N/A";


    // UPDATE SUMMARY

    updateArtifactSummary(artifactOne, artifactTwo);

}


// ========================================
// COMPARISON SUMMARY
// ========================================

function updateArtifactSummary(artifactOne, artifactTwo) {

    const summary = document.getElementById("artifact-summary-content");

    if (!artifactOne || !artifactTwo) {

        summary.textContent =
            "Select two artifacts to see which has higher statistics.";

        return;

    }


    if (artifactOne.id === artifactTwo.id) {

        summary.textContent =
            "Select two different artifacts to compare their statistics.";

        return;

    }


    const stats = [

        { key: "durability", name: "Durability" },

        { key: "attackPower", name: "Attack Power" },

        { key: "attackSpeed", name: "Attack Speed" },

        { key: "defense", name: "Defense" }

    ];


    const artifactOneAdvantages = [];

    const artifactTwoAdvantages = [];

    const equalStats = [];


    stats.forEach(stat => {

        const valueOne = artifactOne[stat.key];

        const valueTwo = artifactTwo[stat.key];


        if (valueOne > valueTwo) {

            artifactOneAdvantages.push(stat.name);

        }

        else if (valueTwo > valueOne) {

            artifactTwoAdvantages.push(stat.name);

        }

        else {

            equalStats.push(stat.name);

        }

    });


    // BUILD SUMMARY

    const sections = [

        {
            name: artifactOne.name,
            advantages: artifactOneAdvantages
        },

        {
            name: artifactTwo.name,
            advantages: artifactTwoAdvantages
        }

    ];


    summary.replaceChildren();


    sections.forEach(section => {

        const container = document.createElement("div");

        container.className = "artifact-summary-card";


        const heading = document.createElement("h3");

        heading.textContent = section.name;

        container.appendChild(heading);


        const description = document.createElement("p");

        description.textContent = section.advantages.length > 0
            ? `Higher statistics: ${section.advantages.join(", ")}`
            : "No higher statistics.";

        container.appendChild(description);

        summary.appendChild(container);

    });


    if (equalStats.length > 0) {

        const equalDescription = document.createElement("p");

        equalDescription.textContent =
            `Equal statistics: ${equalStats.join(", ")}`;

        summary.appendChild(equalDescription);

    }

}


// ========================================
// SELECTION EVENTS
// ========================================

artifactOneSelect.addEventListener(
    "change",
    updateArtifactComparison
);

artifactTwoSelect.addEventListener(
    "change",
    updateArtifactComparison
);


// ========================================
// CLEAR COMPARISON
// ========================================

document.getElementById("clear-artifact-comparison").addEventListener("click", () => {

    artifactOneSelect.value = "";

    artifactTwoSelect.value = "";

    updateArtifactComparison();

});


// ========================================
// INITIAL PAGE STATE
// ========================================

updateArtifactComparison();


</script>

</body>
</html>