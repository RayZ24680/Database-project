<?php
require 'db.php';

$id = $_GET['id'];
$stmt = $conn->prepare(
    "SELECT
        characters.Name,
        characters.Class,
        characters.Image,
        characters.Description,
        characterstats.Health,
        characterstats.Defense,
        characterstats.Strength,
        characterstats.Mana,
        characterstats.Speed,
        characterstats.Range
    FROM characters JOIN characterstats ON characters.Stats = characterstats.Stat_ID
    WHERE characters.ID = ?
        "
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$char = $result->fetch_assoc();

$stmtw = $conn->prepare("
    SELECT
        compare.Weak,
        compare.Strong,
        characters.Class
    FROM characters LEFT JOIN compare ON characters.Class = compare.Weak
    WHERE characters.ID = ?
");
$stmtw->bind_param("i", $id);
$stmtw->execute();
$we = $stmtw->get_result();

$stmts = $conn->prepare("
    SELECT
        compare.Weak,
        compare.Strong,
        characters.Class
    FROM characters LEFT JOIN compare ON characters.Class = compare.Strong
    WHERE characters.ID = ?
");
$stmts->bind_param("i", $id);
$stmts->execute();
$st = $stmts->get_result();

$stmtuw = $conn->prepare(
    "SELECT
        usableweapons.CharacterClass,
        usableweapons.WeaponType,
        characters.Class
    FROM characters JOIN usableweapons ON characters.Class = usableweapons.CharacterClass
    WHERE characters.ID = ?
");
$stmtuw->bind_param("i", $id);
$stmtuw->execute();
$uw = $stmtuw->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $char["Name"];?> | Realm of Heroes</title>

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

        <!-- BACK TO HEROES -->
        <a href="heroes.php" class="back-link">
            ← Back to All Heroes
        </a>


        <!-- HERO OVERVIEW -->
        <section class="hero-overview">

            <div class="hero-detail-image">


                <div class="hero-image-placeholder">
                    <img src=<?= $char["Image"] ?> alt=<?= $char["Name"] ?>>
                </div>

            </div>

            <div class="hero-information">

                <h1><?php echo $char["Name"];?></h1>


                <p class="hero-class">
                    <?php echo $char["Class"]?>
                </p>


                <h2>Description</h2>

                <p>
                    <?= $char["Description"]?>
                </p>

            </div>

        </section>


        <!-- HERO STATISTICS -->
        <section class="hero-statistics">

            <h2>Hero Statistics</h2>

            <div class="hero-stat-grid">

                <div class="hero-stat">
                    <h3>HP</h3>
                    <p><?= $char["Health"]?></p>
                </div>

                <div class="hero-stat">
                    <h3>Mana</h3>
                    <p><?= $char["Mana"] ?></p>
                </div>

                <div class="hero-stat">
                    <h3>Strength</h3>
                    <p><?= $char["Strength"] ?></p>
                </div>

                <div class="hero-stat">
                    <h3>Defense</h3>
                    <p><?= $char["Defense"] ?></p>
                </div>

                <div class="hero-stat">
                    <h3>Attack Speed</h3>
                    <p><?= $char["Speed"] ?></p>
                </div>

                <div class="hero-stat">
                    <h3>Range</h3>
                    <p><?= $char["Range"] ?></p>
                </div>

            </div>

        </section>


        <!-- STRENGTHS AND WEAKNESSES -->
        <section class="hero-traits">

            <div class="hero-strengths">

                <h2>Strong Against</h2>

                <ul>
                    <?php 
                    while($row = $st->fetch_assoc()){
                        echo "<li>" .$row["Weak"]."</li>";
                    }
                     ?>
                </ul>

            </div>


            <div class="hero-weaknesses">

                <h2>Weak Against</h2>

                <ul>
                    <?php 
                    while($row = $we->fetch_assoc()){
                        echo "<li>" .$row["Strong"]."</li>";
                    }
                     ?>
                </ul>

            </div>

        </section>


        <!-- WIELDABLE WEAPONS -->
        <section class="hero-weapons">

            <h2>Wieldable Weapons</h2>
            <ul>
                <?php 
                    while($row = $uw->fetch_assoc()){
                        echo "<li>" .$row["WeaponType"]."</li>";
                    }
                     ?>
            </ul>

            <!--
                DATABASE PLACEHOLDER:

                The backend will retrieve the weapons this hero
                can wield and generate a card for each weapon.
            -->

            <div id="hero-weapons-list" class="hero-weapon-grid">

                <!-- PHP-GENERATED WEAPON CARDS WILL APPEAR HERE -->

            </div>

        </section>

    </main>

</div>

</body>
</html>
