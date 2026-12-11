<?php
require 'db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt1 = $conn->prepare("
    SELECT
        armor.Artifact_ID,
        armor.Name,
        armor.Price,
        armor.Image,
        armor.Description,
        armorstats.Durability,
        armorstats.Defense,
        armorstats.Thorns,
        armorstats.ImpairMovement
    FROM armor
    JOIN armorstats ON armor.Stats = armorstats.Stat_ID
    WHERE armor.Artifact_ID = ?
");
$stmt1->bind_param("i", $id);
$stmt1->execute();
$result = $stmt1->get_result();
$arm = $result->fetch_assoc();
$stmt1->close();

// Similar Armor (random, excluding current armor)
$similarArmor = [];
$simStmt = $conn->prepare("
    SELECT Artifact_ID, Name, Price
    FROM armor
    WHERE Artifact_ID != ?
    ORDER BY RAND()
    LIMIT 4
");
$simStmt->bind_param("i", $id);
$simStmt->execute();
$simResult = $simStmt->get_result();
while ($row = $simResult->fetch_assoc()) {
    $similarArmor[] = $row;
}
$simStmt->close();

// Explore the Wiki: 1 random Hero, Weapon, Armor, and Item
$randHero = $conn->query("SELECT ID AS id, Name AS name, Image AS image FROM characters ORDER BY RAND() LIMIT 1")->fetch_assoc();
$randWeapon = $conn->query("SELECT Artifact_ID AS id, Name AS name, Image AS image FROM weapons ORDER BY RAND() LIMIT 1")->fetch_assoc();
$randItem = $conn->query("SELECT Artifact_ID AS id, Name AS name, Image AS image FROM items ORDER BY RAND() LIMIT 1")->fetch_assoc();

function normalizeImagePath(?string $raw): string {
    if (!$raw) {
        return '';
    }
    $cleaned = trim($raw, " \t\n\r\0\x0B\"'");
    return str_replace('\\', '/', $cleaned);
}

$armImg = normalizeImagePath($arm['Image'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($arm['Name'] ?? 'Armor Details') ?> | Realm of Heroes</title>

    <link rel="stylesheet" href="css/style.css">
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


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <a href="armor.php" class="back-link">
            ← Back to All Armors
        </a>

        <?php if (!$arm): ?>
            <p>Armor not found.</p>
        <?php else: ?>

        <!-- ARMOR OVERVIEW -->
        <section class="armor-detail-overview">

            <!-- ARMOR INFORMATION -->
            <div class="armor-detail-information">

                <h2 id="armor-name"><?= htmlspecialchars($arm["Name"]) ?></h2>

                <!-- DESCRIPTION -->
                <div class="armor-detail-description">

                    <h3>Description</h3>

                    <p id="armor-description">
                        <?= $arm["Description"] ?>
                    </p>

                </div>


                <!-- HOW TO GET -->
                <div class="armor-detail-obtainment">

                    <h3>How to Get</h3>

                    <p id="armor-obtainment">
                        <?php if ((int) $arm["Price"] > 0): ?>
                            Shop price: <?= (int) $arm["Price"] ?>G
                        <?php else: ?>
                            Armor acquisition information will appear here.
                        <?php endif; ?>
                    </p>

                </div>


                <!-- ARMOR STATISTICS -->
                <div class="armor-detail-statistics">

                    <h3>Stats</h3>

                    <ul>

                        <li>
                            <strong>Durability:</strong>
                            <span id="armor-durability"><?= (int) $arm["Durability"] ?></span>
                        </li>

                        <li>
                            <strong>Defense:</strong>
                            <span id="armor-attack-power"><?= (int) $arm["Defense"] ?></span>
                        </li>

                        <li>
                            <strong>Thorns:</strong>
                            <span id="armor-attack-speed"><?= (int) $arm["Thorns"] ?></span>
                        </li>

                        <li>
                            <strong>Impair Movement:</strong>
                            <span id="armor-defense"><?= (int) $arm["ImpairMovement"] ?></span>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- ARMOR IMAGE -->
            <div class="armor-detail-image">

                <?php if ($armImg !== ''): ?>
                    <img
                        id="armor-image"
                        src="<?= htmlspecialchars($armImg) ?>"
                        alt="<?= htmlspecialchars($arm["Name"]) ?>"
                    >
                <?php else: ?>
                    <img
                        id="armor-image"
                        src=""
                        alt="Armor image"
                    >
                <?php endif; ?>

            </div>

        </section>
        <?php endif; ?>


        <!-- LOWER ARMOR CONTENT -->
        <section class="armor-detail-lower">


            <!-- RELATED CATEGORIES -->
            <div class="armor-related-categories">

                <h2>Explore the Wiki</h2>

                <div class="armor-related-grid">

                    <?php if ($randHero): ?>
                        <?php $hImg = normalizeImagePath($randHero['image'] ?? ''); ?>
                        <a href="hero-details.php?id=<?= (int) $randHero['id'] ?>" class="armor-related-card">
                            <div class="armor-related-image">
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
                        <a href="weapon-details.php?id=<?= (int) $randWeapon['id'] ?>" class="armor-related-card">
                            <div class="armor-related-image">
                                <?php if ($wImg !== ''): ?>
                                    <img src="<?= htmlspecialchars($wImg) ?>" alt="<?= htmlspecialchars($randWeapon['name']) ?>">
                                <?php else: ?>
                                    [Weapon Image]
                                <?php endif; ?>
                            </div>
                            <h3>Weapon: <?= htmlspecialchars($randWeapon['name']) ?></h3>
                        </a>
                    <?php endif; ?>

                    <?php if ($randItem): ?>
                        <?php $iImg = normalizeImagePath($randItem['image'] ?? ''); ?>
                        <a href="item-details.php?id=<?= (int) $randItem['id'] ?>" class="armor-related-card">
                            <div class="armor-related-image">
                                <?php if ($iImg !== ''): ?>
                                    <img src="<?= htmlspecialchars($iImg) ?>" alt="<?= htmlspecialchars($randItem['name']) ?>">
                                <?php else: ?>
                                    [Item Image]
                                <?php endif; ?>
                            </div>
                            <h3>Item: <?= htmlspecialchars($randItem['name']) ?></h3>
                        </a>
                    <?php endif; ?>

                </div>

            </div>


            <!-- SIMILAR ARMOR -->
            <aside class="similar-armor">

                <h2>Similar Armor</h2>

                <ul id="similar-armor-list">
                    <?php foreach ($similarArmor as $sim): ?>
                        <li>
                            <a href="armor-details.php?id=<?= (int) $sim['Artifact_ID'] ?>">
                                <?= htmlspecialchars($sim['Name']) ?> (<?= (int) $sim['Price'] ?>G)
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

            </aside>

        </section>

    </main>

</div>

</body>
</html>