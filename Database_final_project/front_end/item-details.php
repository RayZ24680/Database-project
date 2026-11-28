<?php
require 'db.php';

$id = $_GET['id'];
$stmt1 = $conn->prepare("
    SELECT
        items.Name,
        items.Price,
        itemstats.Durability,
        itemstats.Mana,
        itemstats.Health,
        itemstats.Strength,
        itemstats.Speed,
        itemstats.Damage
    FROM items JOIN itemstats ON items.Stats = itemstats.Stat_ID
    WHERE items.Artifact_ID = ?
");
$stmt1->bind_param("i", $id);
$stmt1->execute();
$result = $stmt1->get_result();
$itm = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Item Details | Realm of Heroes</title>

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
        <a href="items.php" class="back-link">
            ← Back to All Items
        </a>

        <!-- ITEM OVERVIEW -->
        <section class="item-detail-overview">

            <!-- ITEM INFORMATION -->
            <div class="item-detail-information">

                <h2 id="item-name"><?= $itm["Name"] ?></h2>

                <!-- DESCRIPTION -->
                <div class="item-detail-description">

                    <h3>Description</h3>

                    <p id="item-description">
                        Item description will appear here.
                    </p>

                </div>


                <!-- HOW TO GET -->
                <div class="item-detail-obtainment">

                    <h3>How to Get</h3>

                    <p id="item-obtainment">
                        <?php echo "Shop Price: ".$itm["Price"]."G" ?>
                    </p>

                </div>


                <!-- ITEM STATISTICS -->
                <div class="item-detail-statistics">

                    <h3>Stats</h3>

                    <ul>

                        <li>
                            <strong>Durability:</strong>
                            <span id="item-durability"><?= $itm["Durability"] ?></span>
                        </li>

                        <li>
                            <strong>Damage Boost:</strong>
                            <span id="item-attack-power"><?= $itm["Damage"] ?></span>
                        </li>

                        <li>
                            <strong>Health Boost:</strong>
                            <span id="item-attack-speed"><?= $itm["Health"] ?></span>
                        </li>

                        <li>
                            <strong>Speed Boost:</strong>
                            <span id="item-defense"><?= $itm["Speed"] ?></span>
                        </li>

                        <li>
                            <strong>Mana Boost:</strong>
                            <span id="item-class"><?= $itm["Mana"] ?></span>
                        </li>


                    </ul>

                </div>

            </div>


            <!-- ITEM IMAGE -->
            <div class="item-detail-image">

                <img
                    id="item-image"
                    src=""
                    alt="Item image"
                >

                <!-- BACKEND IMAGE PLACEHOLDER -->

            </div>

        </section>


        <!-- LOWER ITEM CONTENT -->
        <section class="item-detail-lower">


            <!-- RELATED CATEGORIES -->
            <div class="item-related-categories">

                <h2>Explore the Wiki</h2>

                <div class="item-related-grid">

                    <a href="heroes.php" class="item-related-card">

                        <div class="item-related-image">
                            [Hero Image]
                        </div>

                        <h3>Heroes</h3>

                    </a>


                    <a href="weapons.php" class="item-related-card">

                        <div class="item-related-image">
                            [Weapon Image]
                        </div>

                        <h3>Weapons</h3>

                    </a>


                    <a href="armor.php" class="item-related-card">

                        <div class="item-related-image">
                            [Armor Image]
                        </div>

                        <h3>Armor</h3>

                    </a>

                </div>

            </div>


            <!-- SIMILAR ITEMS -->
            <aside class="similar-items">

                <h2>Similar Items</h2>

                <ul id="similar-items-list">

                    <!-- PHP-GENERATED SIMILAR ITEMS WILL APPEAR HERE -->

                </ul>

            </aside>

        </section>

    </main>

</div>

</body>
</html>
