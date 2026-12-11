<?php
require 'db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt1 = $conn->prepare("
    SELECT
        items.Artifact_ID,
        items.Name,
        items.Price,
        items.Image,
        items.Description,
        itemstats.Durability,
        itemstats.Mana,
        itemstats.Health,
        itemstats.Strength,
        itemstats.Speed,
        itemstats.Damage
    FROM items
    JOIN itemstats ON items.Stats = itemstats.Stat_ID
    WHERE items.Artifact_ID = ?
");
$stmt1->bind_param("i", $id);
$stmt1->execute();
$result = $stmt1->get_result();
$itm = $result->fetch_assoc();
$stmt1->close();

$similarItems = [];
$simStmt = $conn->prepare("
    SELECT Artifact_ID, Name, Price
    FROM items
    WHERE Artifact_ID != ?
    ORDER BY RAND()
    LIMIT 4
");
$simStmt->bind_param("i", $id);
$simStmt->execute();
$simResult = $simStmt->get_result();
while ($row = $simResult->fetch_assoc()) {
    $similarItems[] = $row;
}
$simStmt->close();

// Explore the Wiki: 1 random Hero, Weapon, Armor, and Item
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

$itmImg = normalizeImagePath($itm['Image'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($itm['Name'] ?? 'Item Details') ?> | Realm of Heroes</title>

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
        <a href="items.php" class="back-link">
            ← Back to All Items
        </a>

        <?php if (!$itm): ?>
            <p>Item not found.</p>
        <?php else: ?>

        <!-- ITEM OVERVIEW -->
        <section class="item-detail-overview">

            <!-- ITEM INFORMATION -->
            <div class="item-detail-information">

                <h2 id="item-name"><?= htmlspecialchars($itm["Name"]) ?></h2>

                <!-- DESCRIPTION -->
                <div class="item-detail-description">

                    <h3>Description</h3>

                    <p id="item-description">
                        <?= $itm["Description"] ?>
                    </p>

                </div>


                <!-- HOW TO GET -->
                <div class="item-detail-obtainment">

                    <h3>How to Get</h3>

                    <p id="item-obtainment">
                        <?= "Shop Price: " . (int) $itm["Price"] . "G" ?>
                    </p>

                </div>


                <!-- ITEM STATISTICS -->
                <div class="item-detail-statistics">

                    <h3>Stats</h3>

                    <ul>

                        <li>
                            <strong>Durability:</strong>
                            <span id="item-durability"><?= (int) $itm["Durability"] ?></span>
                        </li>

                        <li>
                            <strong>Damage Boost:</strong>
                            <span id="item-attack-power"><?= (int) $itm["Damage"] ?></span>
                        </li>

                        <li>
                            <strong>Health Boost:</strong>
                            <span id="item-attack-speed"><?= (int) $itm["Health"] ?></span>
                        </li>

                        <li>
                            <strong>Speed Boost:</strong>
                            <span id="item-defense"><?= (int) $itm["Speed"] ?></span>
                        </li>

                        <li>
                            <strong>Mana Boost:</strong>
                            <span id="item-class"><?= (int) $itm["Mana"] ?></span>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- ITEM IMAGE -->
            <div class="item-detail-image">

                <?php if ($itmImg !== ''): ?>
                    <img
                        id="item-image"
                        src="<?= htmlspecialchars($itmImg) ?>"
                        alt="<?= htmlspecialchars($itm["Name"]) ?>"
                    >
                <?php else: ?>
                    <img
                        id="item-image"
                        src=""
                        alt="Item image"
                    >
                <?php endif; ?>

            </div>

        </section>
        <?php endif; ?>


        <!-- LOWER ITEM CONTENT -->
        <section class="item-detail-lower">


            <!-- RELATED CATEGORIES -->
            <div class="item-related-categories">

                <h2>Explore the Wiki</h2>

                <div class="item-related-grid">

                    <?php if ($randHero): ?>
                        <?php $hImg = normalizeImagePath($randHero['image'] ?? ''); ?>
                        <a href="hero-details.php?id=<?= (int) $randHero['id'] ?>" class="item-related-card">
                            <div class="item-related-image">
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
                        <a href="weapon-details.php?id=<?= (int) $randWeapon['id'] ?>" class="item-related-card">
                            <div class="item-related-image">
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
                        <a href="armor-details.php?id=<?= (int) $randArmor['id'] ?>" class="item-related-card">
                            <div class="item-related-image">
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


            <!-- SIMILAR ITEMS -->
            <aside class="similar-items">

                <h2>Similar Items</h2>

                <ul id="similar-items-list">
                    <?php foreach ($similarItems as $sim): ?>
                        <li>
                            <a href="item-details.php?id=<?= (int) $sim['Artifact_ID'] ?>">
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