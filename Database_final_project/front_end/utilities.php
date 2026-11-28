<?php
require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Utilities | Realm of Heroes</title>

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

        <section class="utilities-introduction">

            <h1>Realm of Heroes Utilities</h1>

            <p>
                Explore the available tools and utilities for Realm of Heroes.
                Build characters, compare statistics, examine artifacts,
                and browse available equipment in the shop.
            </p>

        </section>


        <!-- UTILITY CARDS -->
        <section class="utilities-section">

            <h2>Available Tools</h2>

            <div class="utilities-grid">


                <!-- CHARACTER BUILDER -->
                <a href="character-builder.php" class="utility-card">

                    <div class="utility-card-image">
                        <span>Character Builder</span>
                    </div>

                    <div class="utility-card-content">

                        <h3>Character Builder</h3>

                        <p>
                            Create a character loadout by selecting a
                            character, weapon, armor, and item.
                            View the resulting character statistics.
                        </p>

                    </div>

                </a>


                <!-- CHARACTER COMPARISON -->
                <a href="character-comparison.php" class="utility-card">

                    <div class="utility-card-image">
                        <span>Character Comparison</span>
                    </div>

                    <div class="utility-card-content">

                        <h3>Character Comparison</h3>

                        <p>
                            Compare two characters side by side
                            and examine their different statistics
                            and attributes.
                        </p>

                    </div>

                </a>


                <!-- ARTIFACT COMPARISON -->
                <a href="artifact-comparison.php" class="utility-card">

                    <div class="utility-card-image">
                        <span>Artifact Comparison</span>
                    </div>

                    <div class="utility-card-content">

                        <h3>Artifact Comparison Table</h3>

                        <p>
                            Compare equipment attributes and
                            statistics to examine the differences
                            between available artifacts.
                        </p>

                    </div>

                </a>


                <!-- SHOP -->
                <a href="shop.php" class="utility-card">

                    <div class="utility-card-image">
                        <span>Shop</span>
                    </div>

                    <div class="utility-card-content">

                        <h3>Shop</h3>

                        <p>
                            Browse available equipment and
                            explore the items offered in
                            the Realm of Heroes shop.
                        </p>

                    </div>

                </a>


            </div>

        </section>

    </main>

</div>

</body>
</html>
