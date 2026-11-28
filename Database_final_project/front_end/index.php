<?php
require 'db.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realm of Heroes</title>
    <link rel="stylesheet" href="css/style.css?v=2">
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


    <!-- MAIN HOMEPAGE CONTENT -->
    <main class="main-content">

        <!-- GAME INTRODUCTION -->
        <section class="introduction">

            <div class="main-logo">
    <img src="assets/logos/roh-main-logo.png" alt="Realm of Heroes">
</div>

            <div class="game-description">

                <h2>Realm of Heroes (RoH)</h2>

                <p>
                    The Realm of Heroes is an action packed RPG where
                    players can choose from a wide variety of characters
                    and customize them with a plethora of unique and
                    powerful artifacts for a fun and personalized combat.
                    From basic swordsman and mage to rare assassin and
                    tank classes, RoH holds a formidable challenge for
                    action seekers, with a massive shop, black market
                    and in-game auction events players gain multiple ways
                    to get their hands on legendary gear to give them a
                    boost and the ability to dominate the game leaderboards.
                </p>

            </div>

        </section>


        <!-- LOWER HOMEPAGE CONTENT -->
        <section class="homepage-sections">

            <!-- CATEGORY SECTION -->
            <div class="homepage-categories">

                <h2>Explore the Wiki</h2>

                <div class="category-grid">

                    <!-- HEROES -->
                    <a href="heroes.php" class="category-card">

                        <div class="category-image">
                            [Hero Image]
                        </div>

                        <h3>Heroes</h3>

                    </a>


                    <!-- WEAPONS -->
                    <a href="weapons.php" class="category-card">

                        <div class="category-image">
                            [Weapon Image]
                        </div>

                        <h3>Weapons</h3>

                    </a>


                    <!-- ARMOR -->
                    <a href="armor.php" class="category-card">

                        <div class="category-image">
                            [Armor Image]
                        </div>

                        <h3>Armor</h3>

                    </a>

                </div>

            </div>


            <!-- WIKI TOOLS -->
            <aside class="homepage-tools">

                <h2>Wiki Tools</h2>

                <ul>

                    <li>
                        <a href="character-comparison.php">
                            Compare Characters
                        </a>
                    </li>

                    <li>
                        <a href="artifact-comparison.php">
                            Artifact Comparison Table
                        </a>
                    </li>

                    <li>
                        <a href="shop.php">
                            Shop
                        </a>
                    </li>

                    <li>
                        <a href="character-builder.php">
                            Build Character
                        </a>
                    </li>

                </ul>

            </aside>

        </section>

    </main>

</div>

</body>
</html>
