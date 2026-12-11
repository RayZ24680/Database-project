<?php
require 'db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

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
    WHERE characters.ID = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$char = $result->fetch_assoc();
$stmt->close();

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
    WHERE characters.ID = ?"
);
$stmtuw->bind_param("i", $id);
$stmtuw->execute();
$uw = $stmtuw->get_result();

// Fetch character moves and their stat effects
// Fetch ALL moves for this character and their stat effects
$stmtm = $conn->prepare("
    SELECT
        m.Move_ID,
        m.Name AS MoveName,
        m.Cooldown,
        cs.Health,
        cs.Defense,
        cs.Strength,
        cs.Mana,
        cs.Speed,
        cs.range AS EffectRange
    FROM charactermoves cm
    INNER JOIN move m ON cm.MoveID = m.Move_ID
    LEFT JOIN characterstats cs ON m.Effects = cs.Stat_ID
    WHERE cm.CharcterID = ?
    ORDER BY m.Move_ID ASC
");
$stmtm->bind_param("i", $id);
$stmtm->execute();
$movesResult = $stmtm->get_result();
$moves = [];
while ($mRow = $movesResult->fetch_assoc()) {
    $effects = [];
    $statMap = [
        'Health'   => (int) ($mRow['Health'] ?? 0),
        'Defense'  => (int) ($mRow['Defense'] ?? 0),
        'Strength' => (int) ($mRow['Strength'] ?? 0),
        'Mana'     => (int) ($mRow['Mana'] ?? 0),
        'Speed'    => (int) ($mRow['Speed'] ?? 0),
        'Range'    => (int) ($mRow['EffectRange'] ?? 0),
    ];
    foreach ($statMap as $label => $delta) {
        if ($delta !== 0) {
            $sign = $delta > 0 ? '+' : '';
            $effects[] = "{$sign}{$delta} {$label}";
        }
    }
    $mRow['EffectSummary'] = !empty($effects) ? implode(', ', $effects) : 'No stat changes';
    $moves[] = $mRow;
}
$stmtm->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($char["Name"] ?? "Hero Details", ENT_QUOTES, 'UTF-8') ?> | Realm of Heroes</title>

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

        <!-- BACK TO HEROES -->
        <a href="heroes.php" class="back-link">
            ← Back to All Heroes
        </a>

        <?php if (!$char): ?>
            <p>Hero not found.</p>
        <?php else: ?>

        <!-- HERO OVERVIEW -->
        <section class="hero-overview">

            <div class="hero-detail-image">

                <div class="hero-image-placeholder">
                    <img src="<?= htmlspecialchars($char["Image"], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($char["Name"], ENT_QUOTES, 'UTF-8') ?>">
                </div>

            </div>

            <div class="hero-information">

                <h1><?= htmlspecialchars($char["Name"], ENT_QUOTES, 'UTF-8') ?></h1>

                <p class="hero-class">
                    <?= htmlspecialchars($char["Class"], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <h2>Description</h2>

                <p>
                    <?= htmlspecialchars($char["Description"], ENT_QUOTES, 'UTF-8') ?>
                </p>

            </div>

        </section>


        <!-- HERO STATISTICS -->
        <section class="hero-statistics">

            <h2>Hero Statistics</h2>

            <div class="hero-stat-grid">

                <div class="hero-stat">
                    <h3>HP</h3>
                    <p><?= (int) $char["Health"] ?></p>
                </div>

                <div class="hero-stat">
                    <h3>Mana</h3>
                    <p><?= (int) $char["Mana"] ?></p>
                </div>

                <div class="hero-stat">
                    <h3>Strength</h3>
                    <p><?= (int) $char["Strength"] ?></p>
                </div>

                <div class="hero-stat">
                    <h3>Defense</h3>
                    <p><?= (int) $char["Defense"] ?></p>
                </div>

                <div class="hero-stat">
                    <h3>Attack Speed</h3>
                    <p><?= (int) $char["Speed"] ?></p>
                </div>

                <div class="hero-stat">
                    <h3>Range</h3>
                    <p><?= (int) $char["Range"] ?></p>
                </div>

            </div>

        </section>


        <!-- CHARACTER MOVES & EFFECTS -->
        <!-- CHARACTER MOVES & EFFECTS -->
        <section class="hero-statistics">

            <h2>Moves &amp; Effects</h2>

            <?php if (empty($moves)): ?>
                <p>No moves listed for this hero.</p>
            <?php else: ?>
                <div class="hero-stat-grid">
                    <?php foreach ($moves as $mv): ?>
                        <div class="hero-stat">
                            <h3><?= htmlspecialchars($mv["MoveName"], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($mv["EffectSummary"], ENT_QUOTES, 'UTF-8') ?></p>
                            <small>Cooldown: <?= (int) $mv["Cooldown"] ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </section>


        <!-- STRENGTHS AND WEAKNESSES -->
        <section class="hero-traits">

            <div class="hero-strengths">

                <h2>Strong Against</h2>

                <ul>
                    <?php while ($row = $st->fetch_assoc()): ?>
                        <?php if (!empty($row["Weak"])): ?>
                            <li><?= htmlspecialchars($row["Weak"], ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </ul>

            </div>


            <div class="hero-weaknesses">

                <h2>Weak Against</h2>

                <ul>
                    <?php while ($row = $we->fetch_assoc()): ?>
                        <?php if (!empty($row["Strong"])): ?>
                            <li><?= htmlspecialchars($row["Strong"], ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </ul>

            </div>

        </section>


        <!-- WIELDABLE WEAPONS -->
        <section class="hero-weapons">

            <h2>Wieldable Weapons</h2>
            <ul>
                <?php while ($row = $uw->fetch_assoc()): ?>
                    <li><?= htmlspecialchars($row["WeaponType"], ENT_QUOTES, 'UTF-8') ?></li>
                <?php endwhile; ?>
            </ul>

            <div id="hero-weapons-list" class="hero-weapon-grid">


            </div>

        </section>

        <?php endif; ?>

    </main>

</div>

</body>
</html>