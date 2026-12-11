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

    <style>

        /* CONTACT PAGE LAYOUT */

        .contact-overview {
            padding: 30px;
            margin-bottom: 20px;
        }

        .contact-overview h1 {
            margin-bottom: 12px;
        }

        .contact-subtitle {
            color: var(--gold);
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .contact-overview p {
            max-width: 850px;
            line-height: 1.8;
            color: var(--text-muted);
            margin: 0;
        }

        .contact-information {
            padding: 25px;
        }

        .contact-information h2 {
            margin-bottom: 20px;
        }

        .contact-details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .contact-detail {
            padding: 22px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: rgba(56, 39, 29, 0.48);
            min-height: 125px;
        }

        .contact-detail h3 {
            color: var(--gold);
            margin-top: 0;
            margin-bottom: 15px;
        }

        .contact-detail p {
            color: var(--text-main);
            margin: 0;
            line-height: 1.6;
        }

        .contact-team {
            grid-column: 1 / -1;
            text-align: center;
            padding: 25px;
        }

        .contact-team-members {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
        }

        .contact-team-members span {
            color: var(--text-main);
            font-size: 17px;
            font-weight: 600;
        }

        .contact-team-members .team-dot {
            color: var(--copper);
            font-size: 18px;
        }

        @media (max-width: 650px) {

            .contact-details-grid {
                grid-template-columns: 1fr;
            }

            .contact-team {
                grid-column: auto;
            }

            .contact-overview,
            .contact-information {
                padding: 20px;
            }

        }

    </style>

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

        <!-- CONTACT INTRODUCTION -->
        <section class="contact-overview">

            <h1>Contact Us</h1>

            <div class="contact-subtitle">
                Get in Touch with the Realm of Heroes Team
            </div>

            <p>
                Thank you for visiting Realm of Heroes! Whether you have
                questions, feedback, or suggestions regarding the game
                or its wiki, we appreciate hearing from our visitors.
                Use the contact information below to reach our team.
            </p>

        </section>


        <!-- CONTACT INFORMATION -->
        <section class="contact-information">

            <h2>Contact Information</h2>

            <div class="contact-details-grid">

                <!-- EMAIL -->
                <div class="contact-detail">

                    <h3>Email</h3>

                    <p>
                        <a href="mailto:realmofheroesteam@gmail.com">realmofheroesteam@gmail.com</a>
                    </p>

                </div>


                <!-- DISCORD -->
                <div class="contact-detail">

                    <h3>Discord</h3>

                    <p>
                        Coming Soon!
                    </p>

                </div>


                <!-- PROJECT TEAM -->
                <div class="contact-detail contact-team">

                    <h3>Project Team</h3>

                    <p>
                        Realm of Heroes Development Team
                    </p>

                    <div class="contact-team-members">

                        <span>Ray</span>
                        <span class="team-dot">·</span>

                        <span>Justin</span>
                        <span class="team-dot">·</span>

                        <span>Feroh</span>
                        <span class="team-dot">·</span>

                        <span>Jacob</span>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>