<?php
require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About | Realm of Heroes</title>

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

        <!-- ABOUT INTRODUCTION -->
        <section class="about-overview">

            <!-- GAME DESCRIPTION -->
            <div class="about-description">

                <h1>About Realm of Heroes</h1>

                <p>
                    Realm of Heroes (RoH) is an action-packed RPG where
                    players can explore a world filled with heroes,
                    equipment, and challenging combat.
                </p>

                <p>
                    Players can choose from a variety of heroes, each
                    with their own classes, characteristics, strengths,
                    and weaknesses. Weapons, armor, and items provide
                    additional ways to customize characters and develop
                    different playstyles.
                </p>

                <p>
                    Through its equipment, customization options, and
                    various in-game features, Realm of Heroes gives
                    players multiple ways to build their characters
                    and progress through the game.
                </p>

            </div>


            <!-- GAME LOGO -->
            <div class="about-logo">

                <div class="main-logo">
    <img src="assets/logos/roh-main-logo.png" alt="Realm of Heroes">
</div>

            </div>

        </section>


        <!-- WIKI NAVIGATION -->
        <section class="about-wiki-navigation">

            <h2>Explore Realm of Heroes</h2>

            <div class="about-wiki-grid">

                <a href="heroes.php" class="about-wiki-card">

                    <div class="about-wiki-image">
                        [Hero Image]
                    </div>

                    <h3>Heroes</h3>

                </a>


                <a href="weapons.php" class="about-wiki-card">

                    <div class="about-wiki-image">
                        [Weapon Image]
                    </div>

                    <h3>Weapons</h3>

                </a>


                <a href="armor.php" class="about-wiki-card">

                    <div class="about-wiki-image">
                        [Armor Image]
                    </div>

                    <h3>Armor</h3>

                </a>

            </div>

        </section>

    </main>

</div>

</body>
</html>
