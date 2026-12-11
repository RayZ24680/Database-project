<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt1 =$conn->prepare("
    SELECT
        weapons.Artifact_ID,
        weapons.Name,
        weapons.Price,
        weapons.Image,
        weapons.Description,
        weaponstats.Durability,
        weaponstats.Mana,
        weaponstats.AttackSpeed,
        weaponstats.Parry,
        weaponstats.Knockback,
        weaponstats.Damage
    FROM weapons
    JOIN weaponstats ON weapons.Stats = weaponstats.Stat_ID
    WHERE weapons.Artifact_ID = ?
");
$stmt1->bind_param("i", $id);
$stmt1->execute();$result = $stmt1->get_result();
$wep = $result->fetch_assoc();$stmt1->close();

// Similar Weapons (random, excluding current weapon)
$similarWeapons = [];
$simStmt =$conn->prepare("
    SELECT Artifact_ID, Name, Price
    FROM weapons
    WHERE Artifact_ID != ?
    ORDER BY RAND()
    LIMIT 4
");
$simStmt->bind_param("i", $id);$simStmt->execute();
$simResult =$simStmt->get_result();
while ($row =$simResult->fetch_assoc()) {
    $similarWeapons[] =$row;
}
$simStmt->close();

// Explore the Wiki: 1 random Hero, Weapon, Armor, and Item
$randHero =$conn->query("SELECT ID AS id, Name AS name, Image AS image FROM characters ORDER BY RAND() LIMIT 1")->fetch_assoc();
$randArmor =$conn->query("SELECT Artifact_ID AS id, Name AS name, Image AS image FROM armor ORDER BY RAND() LIMIT 1")->fetch_assoc();
$randItem =$conn->query("SELECT Artifact_ID AS id, Name AS name, Image AS image FROM items ORDER BY RAND() LIMIT 1")->fetch_assoc();

function normalizeImagePath(?string $raw): string {
    if (!$raw) {
        return '';
    }
    $cleaned = trim($raw, " \t\n\r\0\x0B\"'");
    return str_replace('\\', '/', $cleaned);
}

$wepImg = normalizeImagePath($wep['Image'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($wep['Name'] ?? 'Weapon Details') ?> | Realm of Heroes</title>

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
        <a href="weapons.php" class="back-link">
            ← Back to All Weapons
        </a>

        <?php if (!$wep): ?>
            <p>Weapon not found.</p>
        <?php else: ?>

        <!-- WEAPON OVERVIEW -->
        <section class="weapon-detail-overview">

            <!-- WEAPON INFORMATION -->
            <div class="weapon-detail-information">

                <h2 id="weapon-name"><?= htmlspecialchars($wep["Name"]) ?></h2>

                <div class="weapon-detail-description">

                    <h3>Description</h3>

                    <p id="weapon-description">
                        <?= $wep["Description"] ?>
                    </p>

                </div>


                <div class="weapon-detail-obtainment">

                    <h3>How to Get</h3>

                    <div id="weapon-obtainment">
                        <?php if ((int) $wep["Price"] > 0): ?>
                            <p>Shop price: <?= (int) $wep["Price"] ?>G</p>
                        <?php endif; ?>
                    </div>

                </div>


                <!-- WEAPON STATISTICS -->
                <div class="weapon-detail-statistics">

                    <h3>Stats</h3>

                    <ul>

                        <li>
                            <strong>Durability:</strong>
                            <span id="weapon-durability"><?= (int) $wep["Durability"] ?></span>
                        </li>

                        <li>
                            <strong>Mana:</strong>
                            <span id="weapon-attack-power"><?= (int) $wep["Mana"] ?></span>
                        </li>

                        <li>
                            <strong>Attack Speed:</strong>
                            <span id="weapon-attack-speed"><?= (int) $wep["AttackSpeed"] ?></span>
                        </li>

                        <li>
                            <strong>Knockback:</strong>
                            <span id="weapon-defense"><?= (int) $wep["Knockback"] ?></span>
                        </li>

                        <li>
                            <strong>Damage:</strong>
                            <span id="weapon-class"><?= (int) $wep["Damage"] ?></span>
                        </li>

                        <li>
                            <strong>Parry:</strong>
                            <span id="weapon-parry"><?= (int) $wep["Parry"] ?></span>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- WEAPON IMAGE -->
            <div class="weapon-detail-image">

                <?php if ($wepImg !== ''): ?>
                    <img
                        id="weapon-image"
                        src="<?= htmlspecialchars($wepImg) ?>"
                        alt="<?= htmlspecialchars($wep["Name"]) ?>"
                    >
                <?php else: ?>
                    <img
                        id="weapon-image"
                        src=""
                        alt="Weapon image"
                    >
                <?php endif; ?>

            </div>

        </section>
        <?php endif; ?>


        <!-- LOWER WEAPON CONTENT -->
        <section class="weapon-detail-lower">


            <!-- RELATED CATEGORIES -->
            <div class="weapon-related-categories">

                <h2>Explore the Wiki</h2>

                <div class="weapon-related-grid">

                    <?php if ($randHero): ?>
                        <?php $hImg = normalizeImagePath($randHero['image'] ?? ''); ?>
                        <a href="hero-details.php?id=<?= (int) $randHero['id'] ?>" class="weapon-related-card">
                            <div class="weapon-related-image" style="object-fit: contain;">
                                <?php if ($hImg !== ''): ?>
                                    <img src="<?= htmlspecialchars($hImg) ?>" alt="<?= htmlspecialchars($randHero['name']) ?>">
                                <?php else: ?>
                                    [Hero Image]
                                <?php endif; ?>
                            </div>
                            <h3>Hero: <?= htmlspecialchars($randHero['name']) ?></h3>
                        </a>
                    <?php endif; ?>


                    <?php if ($randArmor): ?>
                        <?php $aImg = normalizeImagePath($randArmor['image'] ?? ''); ?>
                        <a href="armor-details.php?id=<?= (int) $randArmor['id'] ?>" class="weapon-related-card">
                            <div class="weapon-related-image" style="object-fit: contain;">
                                <?php if ($aImg !== ''): ?>
                                    <img src="<?= htmlspecialchars($aImg) ?>" alt="<?= htmlspecialchars($randArmor['name']) ?>">
                                <?php else: ?>
                                    [Armor Image]
                                <?php endif; ?>
                            </div>
                            <h3>Armor: <?= htmlspecialchars($randArmor['name']) ?></h3>
                        </a>
                    <?php endif; ?>

                    <?php if ($randItem): ?>
                        <?php $iImg = normalizeImagePath($randItem['image'] ?? ''); ?>
                        <a href="item-details.php?id=<?= (int) $randItem['id'] ?>" class="weapon-related-card">
                            <div class="weapon-related-image">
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


            <!-- SIMILAR WEAPONS -->
            <aside class="similar-weapons">

                <h2>Similar Weapons</h2>

                <ul id="similar-weapons-list">
                    <?php foreach ($similarWeapons as$sim): ?>
                        <li>
                            <a href="weapon-details.php?id=<?= (int) $sim['Artifact_ID'] ?>">
                                <?= htmlspecialchars($sim['Name']) ?> (<?= (int)$sim['Price'] ?>G)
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