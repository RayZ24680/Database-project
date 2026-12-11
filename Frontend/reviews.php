<?php
require 'db.php';

$errors = [];
$successMessage = '';

// Handle new review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_review') {
    $authorName = trim($_POST['author_name'] ?? '');
    $title      = trim($_POST['title'] ?? '');
    $comment    = trim($_POST['comment'] ?? '');
    $rating     = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5]
    ]);

    if ($authorName === '' || mb_strlen($authorName) > 50) {
        $errors[] = 'Author name is required (max 50 characters).';
    }
    if ($rating === false || $rating === null) {
        $errors[] = 'Please select a star rating between 1 and 5.';
    }
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Review title is required (max 100 characters).';
    }
    if ($comment === '') {
        $errors[] = 'Please enter your review comment.';
    }

    if (empty($errors)) {
        $insertStmt = $conn->prepare("
            INSERT INTO reviews (Author_Name, Rating, Title, Comment)
            VALUES (?, ?, ?, ?)
        ");
        if ($insertStmt) {
            $insertStmt->bind_param("siss", $authorName, $rating, $title, $comment);
            if ($insertStmt->execute()) {
                $insertStmt->close();
                header("Location: reviews.php?submitted=1");
                exit;
            }
            $errors[] = 'Failed to save review to the database.';
            $insertStmt->close();
        } else {
            $errors[] = 'Database query error while saving review.';
        }
    }
}

if (isset($_GET['submitted']) && $_GET['submitted'] === '1') {
    $successMessage = 'Your review has been submitted!';
}

// Parse star filters (e.g., ?stars[]=1&stars[]=4)
$selectedStars = [];
if (!empty($_GET['stars']) && is_array($_GET['stars'])) {
    foreach ($_GET['stars'] as $rawStar) {
        $star = filter_var($rawStar, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 5]
        ]);
        if ($star !== false && $star !== null) {
            $selectedStars[$star] = $star;
        }
    }
    $selectedStars = array_values($selectedStars);
    sort($selectedStars);
}

// Allowed sort modes
$sortOptions = [
    'top_stars' => 'Rating DESC, Created_At DESC, Review_ID DESC',
    'low_stars' => 'Rating ASC, Created_At DESC, Review_ID DESC',
    'newest'    => 'Created_At DESC, Review_ID DESC',
    'oldest'    => 'Created_At ASC, Review_ID ASC',
];
$sort = $_GET['sort'] ?? 'top_stars';
if (!isset($sortOptions[$sort])) {
    $sort = 'top_stars';
}
$orderBy = $sortOptions[$sort];

// Query matching reviews
$sql = "SELECT Review_ID, Author_Name, Rating, Title, Comment, Created_At FROM reviews";
$params = [];
$types  = '';

if (!empty($selectedStars)) {
    $placeholders = implode(',', array_fill(0, count($selectedStars), '?'));
    $sql .= " WHERE Rating IN ($placeholders)";
    $types .= str_repeat('i', count($selectedStars));
    $params = array_merge($params, $selectedStars);
}

$sql .= " ORDER BY $orderBy";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$reviews = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$totalMatching = count($reviews);
$topLimit      = 10;
$hasExtra      = $totalMatching > $topLimit;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reviews & Feedback | Realm of Heroes</title>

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

        <section class="reviews-header">
            <h1>Player Reviews & Feedback</h1>
            <p>
                Browse top-rated reviews from Realm of Heroes players, filter by one or more star ratings,
                sort the list, or share your own feedback below.
            </p>
        </section>

        <!-- FILTER & SORT TOOLBAR -->
        <section class="reviews-controls">
            <form method="get" action="reviews.php" class="reviews-toolbar" id="review-filter-form">

                <div class="star-filter-group">
                    <span class="star-filter-label">Filter by Stars:</span>
                    <?php for ($star = 5; $star >= 1; $star--): ?>
                        <?php $checked = in_array($star, $selectedStars, true) ? 'checked' : ''; ?>
                        <label class="star-chip">
                            <input
                                type="checkbox"
                                name="stars[]"
                                value="<?= $star ?>"
                                <?= $checked ?>
                            >
                            <span><?= $star ?> ★</span>
                        </label>
                    <?php endfor; ?>
                    <button type="submit" class="reviews-btn">Apply</button>
                    <a href="reviews.php" class="reviews-btn-secondary">Reset</a>
                </div>

                <div class="reviews-sort-group">
                    <label for="sort-select">Sort By:</label>
                    <select id="sort-select" name="sort" onchange="this.form.submit()">
                        <option value="top_stars" <?= $sort === 'top_stars' ? 'selected' : '' ?>>Highest Stars (Default)</option>
                        <option value="low_stars" <?= $sort === 'low_stars' ? 'selected' : '' ?>>Lowest Stars</option>
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                        <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
                    </select>
                </div>

            </form>
        </section>

        <!-- REVIEWS LIST -->
        <section class="reviews-list-panel">
            <div class="reviews-list-header">
                <h2>
                    <?php if (empty($selectedStars)): ?>
                        <?= $hasExtra ? "Top {$topLimit} Reviews" : "Reviews ({$totalMatching})" ?>
                    <?php else: ?>
                        Filtered Reviews (<?= $totalMatching ?>)
                    <?php endif; ?>
                </h2>

                <span class="reviews-summary" id="reviews-count-label">
                    <?php if ($totalMatching === 0): ?>
                        Showing 0 of 0 reviews
                    <?php elseif ($hasExtra): ?>
                        Showing top <?= $topLimit ?> of <?= $totalMatching ?> matching reviews
                    <?php else: ?>
                        Showing all <?= $totalMatching ?> matching <?= $totalMatching === 1 ? 'review' : 'reviews' ?>
                    <?php endif; ?>
                </span>
            </div>

            <?php if ($totalMatching === 0): ?>
                <p class="reviews-summary">No reviews match your selected star filter.</p>
            <?php else: ?>
                <div class="reviews-cards" id="reviews-cards">
                    <?php foreach ($reviews as $index => $rev): ?>
                        <?php
                            $ratingInt = (int) $rev['Rating'];
                            $starsText = str_repeat('★', $ratingInt) . str_repeat('☆', 5 - $ratingInt);
                            $extraClass = ($hasExtra && $index >= $topLimit) ? ' is-collapsed-extra' : '';
                        ?>
                        <article class="review-card<?= $extraClass ?>">
                            <div class="review-card-top">
                                <span class="review-stars" aria-label="<?= $ratingInt ?> out of 5 stars">
                                    <?= $starsText ?> (<?= $ratingInt ?>/5)
                                </span>
                                <span class="review-meta">
                                    By <strong><?= htmlspecialchars($rev['Author_Name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    • <?= htmlspecialchars($rev['Created_At'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>
                            <h3><?= htmlspecialchars($rev['Title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= nl2br(htmlspecialchars($rev['Comment'], ENT_QUOTES, 'UTF-8')) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if ($hasExtra): ?>
                    <div class="reviews-expand-wrap">
                        <button
                            type="button"
                            id="toggle-all-reviews-btn"
                            class="reviews-btn"
                            data-total="<?= $totalMatching ?>"
                            data-limit="<?= $topLimit ?>"
                        >
                            Show All <?= $totalMatching ?> Reviews
                        </button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <!-- WRITE A REVIEW FORM -->
        <section class="reviews-form-panel">
            <h2>Write a Review</h2>

            <?php if (!empty($errors)): ?>
                <div class="review-alert review-alert-error">
                    <?php foreach ($errors as $err): ?>
                        <div><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($successMessage !== ''): ?>
                <div class="review-alert review-alert-success">
                    <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="reviews.php" class="review-form-grid">
                <input type="hidden" name="action" value="add_review">

                <div class="review-field">
                    <label for="author_name">Your Name</label>
                    <input
                        type="text"
                        id="author_name"
                        name="author_name"
                        maxlength="50"
                        required
                        value="<?= htmlspecialchars($_POST['author_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="e.g., Aldric"
                    >
                </div>

                <div class="review-field">
                    <label for="rating">Star Rating</label>
                    <select id="rating" name="rating" required>
                        <option value="">Select stars...</option>
                        <?php for ($s = 5; $s >= 1; $s--): ?>
                            <?php $sel = ((string) ($_POST['rating'] ?? '') === (string) $s) ? 'selected' : ''; ?>
                            <option value="<?= $s ?>" <?= $sel ?>><?= $s ?> <?= $s === 1 ? 'Star' : 'Stars' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="review-field review-field-full">
                    <label for="title">Review Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        maxlength="100"
                        required
                        value="<?= htmlspecialchars($_POST['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Summarize your experience..."
                    >
                </div>

                <div class="review-field review-field-full">
                    <label for="comment">Your Review</label>
                    <textarea
                        id="comment"
                        name="comment"
                        required
                        placeholder="Share thoughts on combat, classes, artifacts, or the wiki..."
                    ><?= htmlspecialchars($_POST['comment'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="review-field review-field-full">
                    <button type="submit" class="reviews-btn">Submit Review</button>
                </div>
            </form>
        </section>

    </main>

</div>

<script>
(function () {
    const toggleBtn = document.getElementById('toggle-all-reviews-btn');
    if (!toggleBtn) return;

    const cards = Array.from(document.querySelectorAll('#reviews-cards .review-card'));
    const countLabel = document.getElementById('reviews-count-label');
    const total = Number(toggleBtn.dataset.total || cards.length);
    const limit = Number(toggleBtn.dataset.limit || 10);
    let expanded = false;

    toggleBtn.addEventListener('click', function () {
        expanded = !expanded;

        cards.forEach((card, idx) => {
            if (idx >= limit) {
                card.classList.toggle('is-collapsed-extra', !expanded);
            }
        });

        if (expanded) {
            toggleBtn.textContent = `Show Top ${limit} Reviews`;
            if (countLabel) {
                countLabel.textContent = `Showing all ${total} matching reviews`;
            }
        } else {
            toggleBtn.textContent = `Show All ${total} Reviews`;
            if (countLabel) {
                countLabel.textContent = `Showing top ${limit} of ${total} matching reviews`;
            }
        }
    });
})();
</script>

</body>
</html>