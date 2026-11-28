<?php
require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beginners Guide | Realm of Heroes</title>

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

        <!-- GUIDE INTRODUCTION -->
        <section class="guide-introduction">

            <h1>Beginner's Guide to Realm of Heroes</h1>

            <p>
                Welcome to Realm of Heroes! Whether you are completely
                new to the game or looking to understand its different
                features, this guide will help you get familiar with
                the basics and navigate your way through the world of RoH.
            </p>

            <p>
                This guide introduces the different character and
                equipment categories, explains the information available
                throughout the wiki, and helps you get started.
            </p>

        </section>


        <!-- GUIDE CONTENT -->
        <section class="guide-content">

            <!-- GETTING STARTED -->
            <div class="guide-section">

                <h2>1. Getting Started</h2>

                <p>
                    Start by familiarizing yourself with the game and
                    its available features. Realm of Heroes offers
                    different heroes, equipment, and customization
                    options that allow players to develop their own
                    characters.
                </p>

                <p>
                    If you are new, take some time to explore the wiki
                    and learn what each category offers.
                </p>

            </div>


            <!-- HEROES -->
            <div class="guide-section">

                <h2>2. Choosing Your Hero</h2>

                <p>
                    Heroes are the playable characters in Realm of
                    Heroes. Each hero has their own class, statistics,
                    strengths, and weaknesses.
                </p>

                <p>
                    Explore the Heroes section to learn about the
                    available characters and compare their attributes.
                </p>

                <a href="heroes.php" class="guide-link">
                    Explore Heroes →
                </a>

            </div>


            <!-- WEAPONS -->
            <div class="guide-section">

                <h2>3. Understanding Weapons</h2>

                <p>
                    Weapons are an important part of character
                    customization. Each weapon has its own attributes,
                    including durability, attack power, attack speed,
                    defense, and class.
                </p>

                <p>
                    Reviewing these attributes can help you understand
                    the differences between available weapons.
                </p>

                <a href="weapons.php" class="guide-link">
                    Explore Weapons →
                </a>

            </div>


            <!-- ARMOR -->
            <div class="guide-section">

                <h2>4. Understanding Armor</h2>

                <p>
                    Armor provides another way to customize your
                    character. Like weapons, armor has its own
                    attributes that can affect how a character performs.
                </p>

                <p>
                    Browse the Armor section to view available equipment
                    and compare its statistics.
                </p>

                <a href="armor.php" class="guide-link">
                    Explore Armor →
                </a>

            </div>


            <!-- ITEMS -->
            <div class="guide-section">

                <h2>5. Exploring Items</h2>

                <p>
                    Items provide additional equipment and
                    customization options throughout Realm of Heroes.
                    Browse the Items section to discover what is
                    available.
                </p>

                <a href="items.php" class="guide-link">
                    Explore Items →
                </a>

            </div>


            <!-- WIKI TOOLS -->
            <div class="guide-section">

                <h2>6. Using the Wiki Tools</h2>

                <p>
                    Realm of Heroes includes several tools designed
                    to help players explore and compare different
                    aspects of the game.
                </p>

                <ul>
                    <li>Character Comparison – Compare different heroes.</li>
                    <li>Artifact Comparison Table – Compare equipment.</li>
                    <li>Build Character – Explore character building.</li>
                    <li>Shop – Browse available equipment and items.</li>
                </ul>

                <a href="character-builder.php" class="guide-link">
                    Explore Wiki Tools →
                </a>

            </div>


            <!-- FINAL SECTION -->
            <div class="guide-section guide-ending">

                <h2>Ready to Explore?</h2>

                <p>
                    Now that you have an introduction to the different
                    features of Realm of Heroes, start exploring the
                    wiki and discover the heroes, weapons, armor, and
                    items available throughout the game.
                </p>

                <a href="index.php" class="guide-link">
                    Return to Main Page →
                </a>

            </div>

        </section>

    </main>

</div>

</body>
</html>
