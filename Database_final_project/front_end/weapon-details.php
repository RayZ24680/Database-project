<?php
require 'db.php';

$id = $_GET['id'];
$stmt1 = $conn->prepare("
    SELECT
        weapons.Name,
        weapons.Price,
        weaponstats.Durability,
        weaponstats.Mana,
        weaponstats.AttackSpeed,
        weaponstats.Parry,
        weaponstats.Knockback,
        weaponstats.Damage
    FROM weapons JOIN weaponstats ON weapons.Stats = weaponstats.Stat_ID
    WHERE weapons.Artifact_ID = ?
");
$stmt1->bind_param("i", $id);
$stmt1->execute();
$result = $stmt1->get_result();
$wep = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Weapon Details | Realm of Heroes</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="website">

    <!-- TOP NAVIGATION BAR -->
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

        <!-- SEARCH BAR -->
        <form class="search-bar" action="#" method="get">

            <input
                type="search"
                name="search"
                placeholder="Search Realm of Heroes..."
            >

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
        <a href="weapons.php" class="back-link">
            ← Back to All Weapons
        </a>

        <!-- WEAPON OVERVIEW -->
        <section class="weapon-detail-overview">

            <!-- WEAPON INFORMATION -->
            <div class="weapon-detail-information">

                <h2 id="weapon-name"><?= $wep["Name"] ?></h2>

                <div class="weapon-detail-description">

                    <h3>Description</h3>

                    <p id="weapon-description">
                        Weapon description will appear here.
                    </p>

                </div>


                <div class="weapon-detail-obtainment">

                    <h3>How to Get</h3>

                    <p id="weapon-obtainment">
                        <?php 
                        if($wep["Price"] > 0){
                            echo "<p>Shop price: ".$wep["Price"]."G</p>";
                        }
                         ?>
                    </p>

                </div>


                <!-- WEAPON STATISTICS -->
                <div class="weapon-detail-statistics">

                    <h3>Stats</h3>

                    <ul>

                        <li>
                            <strong>Durability:</strong>
                            <span id="weapon-durability"><?= $wep["Durability"] ?></span>
                        </li>

                        <li>
                            <strong>Mana:</strong>
                            <span id="weapon-attack-power"><?= $wep["Mana"] ?></span>
                        </li>

                        <li>
                            <strong>Attack Speed:</strong>
                            <span id="weapon-attack-speed"><?= $wep["AttackSpeed"] ?></span>
                        </li>

                        <li>
                            <strong>Knockback:</strong>
                            <span id="weapon-defense"><?= $wep["Knockback"] ?></span>
                        </li>

                        <li>
                            <strong>Damage:</strong>
                            <span id="weapon-class"><?= $wep["Damage"] ?></span>
                        </li>

                        <li>
                            <strong>Parry:</strong>
                            <span id="weapon-class"><?= $wep["Parry"] ?></span>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- WEAPON IMAGE -->
            <div class="weapon-detail-image">

                <img
                    id="weapon-image"
                    src=""
                    alt="Weapon image"
                >

                <!-- BACKEND IMAGE PLACEHOLDER -->

            </div>

        </section>


        <!-- LOWER WEAPON CONTENT -->
        <section class="weapon-detail-lower">


            <!-- RELATED CATEGORIES -->
            <div class="weapon-related-categories">

                <h2>Explore the Wiki</h2>

                <div class="weapon-related-grid">

                    <a href="heroes.php" class="weapon-related-card">

                        <div class="weapon-related-image">
                            [Hero Image]
                        </div>

                        <h3>Heroes</h3>

                    </a>


                    <a href="weapons.php" class="weapon-related-card">

                        <div class="weapon-related-image">
                            [Weapon Image]
                        </div>

                        <h3>Weapons</h3>

                    </a>


                    <a href="armor.php" class="weapon-related-card">

                        <div class="weapon-related-image">
                            [Armor Image]
                        </div>

                        <h3>Armor</h3>

                    </a>

                </div>

            </div>


            <!-- SIMILAR WEAPONS -->
            <aside class="similar-weapons">

                <h2>Similar Weapons</h2>

                <ul id="similar-weapons-list">

                    <!-- PHP-GENERATED SIMILAR WEAPONS WILL APPEAR HERE -->

                </ul>

            </aside>

        </section>

    </main>

</div>

</body>
</html>
