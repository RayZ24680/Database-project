<?php
require 'db.php';

$result = $conn->query(
    "SELECT Name, ID, Class FROM characters"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Heroes | Realm of Heroes</title>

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

        <!-- HEROES INTRODUCTION -->
        <section class="welcome-section">

            <h2>Heroes</h2>

            <p>
                Heroes are the playable characters in Realm of Heroes.
                Players can choose from a variety of heroes, each with
                their own characteristics, classes, strengths, and
                weaknesses.
            </p>

        </section>


        <section class="categories">

            <h2>All Heroes</h2>
            

            <div id="hero-list" class="hero-grid">

                <!-- PHP-GENERATED HEROES HERE -->
                <?php while($row = $result->fetch_assoc()): ?>
                <div>
                <h3><a href="hero-details.php?id=<?= $row["ID"] ?>">
                    <?= $row["Name"] ?></a>
                </h3>
                <p><?= $row["Class"] ?></p>
                </div>

                <?php endwhile; ?>
                

            </div>

        </section>

    </main>

</div>

</body>
</html>
