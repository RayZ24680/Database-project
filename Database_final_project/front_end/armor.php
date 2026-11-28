<?php
require 'db.php';
$result = $conn->query(
    "SELECT Artifact_ID, Name FROM armor"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Armor | Realm of Heroes</title>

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

        <div class="search-bar">
            <input type="text" placeholder="Search Realm of Heroes...">
            <button type="button">Search</button>
        </div>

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

        <!-- ARMOR INTRODUCTION -->
        <section class="welcome-section">

            <h2>Armor</h2>

            <p>
                Armor is equipment used by heroes in Realm of Heroes
                to provide defensive attributes during combat. Different
                armor pieces have their own characteristics and statistics
                that can influence a hero's performance in battle.
            </p>

        </section>


        <!-- ALL ARMOR -->
        <section class="categories">

            <h2>All Armor</h2>

            <!--
                DATABASE PLACEHOLDER:

                The backend will retrieve all armor records from the
                database and generate an armor card for each result.

                Each card can contain the armor's image, name, and a
                link to its individual armor details page.
            -->

            <div id="armor-list" class="armor-grid">

                <!-- PHP-GENERATED ARMOR CARDS WILL APPEAR HERE -->
                 
                <?php while($row = $result->fetch_assoc()): ?>
                <div>
                <h3><a href="armor-details.php?id=<?= $row["Artifact_ID"] ?>">
                    <?= $row["Name"] ?></a>
                </h3>
                </div>

                <?php endwhile; ?>
                 

            </div>

        </section>

    </main>

</div>

</body>
</html>
