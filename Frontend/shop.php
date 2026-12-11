<?php
require 'db.php';

$allowedCategories = ['all', 'Weapon', 'Armor', 'Item'];
$category = $_GET['category'] ?? 'all';
if (!in_array($category, $allowedCategories, true)) {
    $category = 'all';
}

$allowedSorts = ['default', 'low-high', 'high-low', 'name-asc', 'name-desc'];
$sort = $_GET['sort'] ?? 'default';
if (!in_array($sort, $allowedSorts, true)) {
    $sort = 'default';
}

$search = trim($_GET['q'] ?? '');
$searchLike = '%' . $search . '%';

$sql = "
    SELECT *
    FROM (
        SELECT
            w.Artifact_ID AS id,
            w.Name AS name,
            'Weapon' AS category,
            w.Price AS price,
            w.Image AS image,
            ws.Durability AS durability
        FROM weapons w
        INNER JOIN weaponstats ws ON w.Stats = ws.Stat_ID

        UNION ALL

        SELECT
            a.Artifact_ID AS id,
            a.Name AS name,
            'Armor' AS category,
            a.Price AS price,
            a.Image AS image,
            ars.Durability AS durability
        FROM armor a
        INNER JOIN armorstats ars ON a.Stats = ars.Stat_ID

        UNION ALL

        SELECT
            i.Artifact_ID AS id,
            i.Name AS name,
            'Item' AS category,
            i.Price AS price,
            i.Image AS image,
            ist.Durability AS durability
        FROM items i
        INNER JOIN itemstats ist ON i.Stats = ist.Stat_ID
    ) AS shop_catalog
    WHERE (? = 'all' OR category = ?)
      AND (? = '' OR name LIKE ?)
    ORDER BY
        CASE WHEN ? = 'low-high' THEN price END ASC,
        CASE WHEN ? = 'high-low' THEN price END DESC,
        CASE WHEN ? = 'name-asc' THEN name END ASC,
        CASE WHEN ? = 'name-desc' THEN name END DESC,
        id ASC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Query preparation failed: " . $conn->error);
}

$stmt->bind_param(
    "ssssssss",
    $category,
    $category,
    $search,
    $searchLike,
    $sort,
    $sort,
    $sort,
    $sort
);

$stmt->execute();
$result = $stmt->get_result();
$shopItems = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

function normalizeImagePath(?string $raw): string {
    if (!$raw) {
        return '';
    }
    $cleaned = trim($raw, " \t\n\r\0\x0B\"'");
    return str_replace('\\', '/', $cleaned);
}

function getDetailPageUrl(array $item): string {
    $id = (int) $item['id'];
    return match ($item['category'] ?? '') {
        'Weapon' => "weapon-details.php?id={$id}",
        'Armor'  => "armor-details.php?id={$id}",
        'Item'   => "item-details.php?id={$id}",
        default  => '#',
    };
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shop | Realm of Heroes</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="website">

    <!-- TOP NAVIGATION -->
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

        <form class="search-bar" action="shop.php" method="get">
            <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
            <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
            <input
                type="search"
                id="shop-search"
                name="q"
                value="<?= htmlspecialchars($search) ?>"
                placeholder="Search Shop..."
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

        <section class="shop-page">

            <h1>Shop</h1>

            <p class="shop-description">
                Browse the available weapons, armor, and items
                in Realm of Heroes. Explore their durability
                and prices.
            </p>


            <!-- SHOP FILTERS -->
            <form id="shop-filters-form" action="shop.php" method="get" class="shop-toolbar">
                <?php if ($search !== ''): ?>
                    <input type="hidden" name="q" value="<?= htmlspecialchars($search) ?>">
                <?php endif; ?>

                <!-- CATEGORY TABS -->
                <div class="shop-category-tabs">
                    <?php
                    $tabs = [
                        'all'    => 'All',
                        'Weapon' => 'Weapons',
                        'Armor'  => 'Armors',
                        'Item'   => 'Items',
                    ];
                    foreach ($tabs as $val => $label):
                    ?>
                        <button
                            type="submit"
                            name="category"
                            value="<?= htmlspecialchars($val) ?>"
                            class="shop-category-button <?= $category === $val ? 'active' : '' ?>"
                        >
                            <?= htmlspecialchars($label) ?>
                        </button>
                    <?php endforeach; ?>
                </div>


                <!-- SORT FILTER -->
                <div class="shop-filter-options">

                    <div class="shop-filter-group">

                        <label for="shop-sort">Sort By:</label>

                        <select id="shop-sort" name="sort" onchange="this.form.submit()">
                            <option value="default" <?= $sort === 'default' ? 'selected' : '' ?>>Default</option>
                            <option value="low-high" <?= $sort === 'low-high' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="high-low" <?= $sort === 'high-low' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="name-asc" <?= $sort === 'name-asc' ? 'selected' : '' ?>>Name: A to Z</option>
                            <option value="name-desc" <?= $sort === 'name-desc' ? 'selected' : '' ?>>Name: Z to A</option>
                        </select>

                    </div>

                </div>

            </form>


            <!-- SHOP ITEM GRID -->
            <section class="shop-items">

                <div id="shop-item-grid" class="shop-item-grid">
                    <?php foreach ($shopItems as $item): ?>
                        <?php
                        $imgSrc = normalizeImagePath($item['image'] ?? '');
                        $detailUrl = getDetailPageUrl($item);
                        ?>
                        <a href="<?= htmlspecialchars($detailUrl) ?>" class="shop-item-card-link">
                            <article class="shop-item-card">

                                <div class="shop-item-header">
                                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                                    <span class="shop-item-price"><?= (int) $item['price'] ?>g</span>
                                </div>

                                <div class="shop-item-information">

                                    <div class="shop-item-image">
                                        <?php if ($imgSrc !== ''): ?>
                                            <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                        <?php else: ?>
                                            <span>Item Image</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="shop-item-statistics">
                                        <p>
                                            <span>Durability: </span>
                                            <strong><?= (int) $item['durability'] ?></strong>
                                        </p>
                                    </div>

                                </div>

                            </article>
                        </a>
                    <?php endforeach; ?>
                </div>

                <p id="shop-no-results" class="shop-no-results" <?= count($shopItems) !== 0 ? 'hidden' : '' ?>>
                    No equipment matches your filters.
                </p>

            </section>

        </section>

    </main>

</div>

</body>
</html>