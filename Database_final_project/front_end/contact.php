<?php
require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact | Realm of Heroes</title>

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

        <section class="contact-overview">

            <h1>Contact Us</h1>

            <p>
                Thank you for visiting Realm of Heroes!
                If you have questions, feedback, or suggestions
                regarding the game or its wiki, you can reach
                out to us through the contact information below.
            </p>

        </section>


        <!-- CONTACT INFORMATION -->
        <section class="contact-information">

            <h2>Contact Information</h2>

            <div class="contact-detail">

                <h3>Email</h3>

                <p>
                    [Realm of Heroes Email Address]
                </p>

            </div>


            <div class="contact-detail">

                <h3>Discord</h3>

                <p>
                    [Realm of Heroes Discord Link]
                </p>

            </div>


            <div class="contact-detail">

                <h3>Project Team</h3>

                <p>
                    Realm of Heroes Development Team
                </p>

            </div>

        </section>

    </main>

</div>

</body>
</html>
