<?php
require 'db.php';

$id = $_GET['id'];
$stmt1 = $conn->prepare("
    SELECT
        armor.Name,
        armor.Price,
        armorstats.Durability,
        armorstats.Defense,
        armorstats.Thorns,
        armorstats.ImpairMovement
    FROM armor JOIN armorstats ON armor.Stats = armorstats.Stat_ID
    WHERE armor.Artifact_ID = ?
");
$stmt1->bind_param("i", $id);
$stmt1->execute();
$result = $stmt1->get_result();
$arm = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Armor Details | Realm of Heroes</title>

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

        <a href="armor.php" class="back-link">
                ← Back to All Armors
        </a>

        <!-- ARMOR OVERVIEW -->
        <section class="armor-detail-overview">

            <!-- ARMOR INFORMATION -->
            <div class="armor-detail-information">

                <h2 id="armor-name"><?= $arm["Name"] ?></h2>

                <!-- DESCRIPTION -->
                <div class="armor-detail-description">

                    <h3>Description</h3>

                    <p id="armor-description">
                        Armor description will appear here.
                    </p>

                </div>


                <!-- HOW TO GET -->
                <div class="armor-detail-obtainment">

                    <h3>How to Get</h3>

                    <p id="armor-obtainment">
                        Armor acquisition information will appear here.
                    </p>

                </div>


                <!-- ARMOR STATISTICS -->
                <div class="armor-detail-statistics">

                    <h3>Stats</h3>

                    <ul>

                        <li>
                            <strong>Durability:</strong>
                            <span id="armor-durability"><?= $arm["Durability"]?></span>
                        </li>

                        <li>
                            <strong>Defense:</strong>
                            <span id="armor-attack-power"><?= $arm["Defense"]?></span>
                        </li>

                        <li>
                            <strong>Thorns:</strong>
                            <span id="armor-attack-speed"><?= $arm["Thorns"]?></span>
                        </li>

                        <li>
                            <strong>Impair Movement:</strong>
                            <span id="armor-defense"><?= $arm["ImpairMovement"]?></span>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- ARMOR IMAGE -->
            <div class="armor-detail-image">

                <img
                    id="armor-image"
                    src=""
                    alt="Armor image"
                >

                <!-- BACKEND IMAGE PLACEHOLDER -->

            </div>

        </section>


        <!-- LOWER ARMOR CONTENT -->
        <section class="armor-detail-lower">


            <!-- RELATED CATEGORIES -->
            <div class="armor-related-categories">

                <h2>Explore the Wiki</h2>

                <div class="armor-related-grid">

                    <a href="heroes.php" class="armor-related-card">

                        <div class="armor-related-image">
                            [Hero Image]
                        </div>

                        <h3>Heroes</h3>

                    </a>


                    <a href="weapons.php" class="armor-related-card">

                        <div class="armor-related-image">
                            [Weapon Image]
                        </div>

                        <h3>Weapons</h3>

                    </a>


                    <a href="items.php" class="armor-related-card">

                        <div class="armor-related-image">
                            [Item Image]
                        </div>

                        <h3>Items</h3>

                    </a>

                </div>

            </div>


            <!-- SIMILAR ARMOR -->
            <aside class="similar-armor">

                <h2>Similar Armor</h2>

                <ul id="similar-armor-list">

                    <!-- PHP-GENERATED SIMILAR ARMOR WILL APPEAR HERE -->

                </ul>

            </aside>

        </section>

    </main>

</div>

</body>
</html>
