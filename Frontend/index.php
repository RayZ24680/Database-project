<?php
require 'db.php';

// Explore the Wiki: 1 random Hero, Weapon, and Armor
$randHero = $conn->query("SELECT ID AS id, Name AS name, Image AS image FROM characters ORDER BY RAND() LIMIT 1")->fetch_assoc();
$randWeapon = $conn->query("SELECT Artifact_ID AS id, Name AS name, Image AS image FROM weapons ORDER BY RAND() LIMIT 1")->fetch_assoc();
$randArmor = $conn->query("SELECT Artifact_ID AS id, Name AS name, Image AS image FROM armor ORDER BY RAND() LIMIT 1")->fetch_assoc();

function normalizeImagePath(?string $raw): string {
    if (!$raw) {
        return '';
    }
    $cleaned = trim($raw, " \t\n\r\0\x0B\"'");
    return str_replace('\\', '/', $cleaned);
}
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
            </a>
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
            <a href="reviews.php">Reviews</a>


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

                    <?php if ($randHero): ?>
                        <?php $hImg = normalizeImagePath($randHero['image'] ?? ''); ?>
                        <a href="hero-details.php?id=<?= (int) $randHero['id'] ?>" class="category-card">
                            <div class="category-image">
                                <?php if ($hImg !== ''): ?>
                                    <img src="<?= htmlspecialchars($hImg) ?>" alt="<?= htmlspecialchars($randHero['name']) ?>">
                                <?php else: ?>
                                    [Hero Image]
                                <?php endif; ?>
                            </div>
                            <h3>Hero: <?= htmlspecialchars($randHero['name']) ?></h3>
                        </a>
                    <?php endif; ?>

                    <?php if ($randWeapon): ?>
                        <?php $wImg = normalizeImagePath($randWeapon['image'] ?? ''); ?>
                        <a href="weapon-details.php?id=<?= (int) $randWeapon['id'] ?>" class="category-card">
                            <div class="category-image">
                                <?php if ($wImg !== ''): ?>
                                    <img src="<?= htmlspecialchars($wImg) ?>" alt="<?= htmlspecialchars($randWeapon['name']) ?>">
                                <?php else: ?>
                                    [Weapon Image]
                                <?php endif; ?>
                            </div>
                            <h3>Weapon: <?= htmlspecialchars($randWeapon['name']) ?></h3>
                        </a>
                    <?php endif; ?>

                    <?php if ($randArmor): ?>
                        <?php $aImg = normalizeImagePath($randArmor['image'] ?? ''); ?>
                        <a href="armor-details.php?id=<?= (int) $randArmor['id'] ?>" class="category-card">
                            <div class="category-image">
                                <?php if ($aImg !== ''): ?>
                                    <img src="<?= htmlspecialchars($aImg) ?>" alt="<?= htmlspecialchars($randArmor['name']) ?>">
                                <?php else: ?>
                                    [Armor Image]
                                <?php endif; ?>
                            </div>
                            <h3>Armor: <?= htmlspecialchars($randArmor['name']) ?></h3>
                        </a>
                    <?php endif; ?>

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