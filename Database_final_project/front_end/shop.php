<?php
require 'db.php';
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
        </div>


        <nav class="top-navigation">
            <a href="heroes.php">Heroes</a>
            <a href="weapons.php">Weapons</a>
            <a href="armor.php">Armor</a>
            <a href="items.php">Items</a>
            <a href="utilities.php">Utilities</a>
        </nav>

        <form class="search-bar" action="#" method="get">
            <input type="search" id="shop-search" placeholder="Search Shop...">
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

        <section class="shop-page">

            <h1>Shop</h1>

            <p class="shop-description">
                Browse the available weapons, armor, and items
                in Realm of Heroes. Explore their attributes,
                class requirements, and prices.
            </p>


            <!-- SHOP FILTERS -->
            <div class="shop-toolbar">

                <!-- CATEGORY TABS -->
                <div class="shop-category-tabs">

                    <button class="shop-category-button active" data-category="all">
                        All
                    </button>

                    <button class="shop-category-button" data-category="Weapon">
                        Weapons
                    </button>

                    <button class="shop-category-button" data-category="Armor">
                        Armors
                    </button>

                    <button class="shop-category-button" data-category="Item">
                        Items
                    </button>

                </div>


                <!-- SORT AND CLASS FILTERS -->
                <div class="shop-filter-options">

                    <div class="shop-filter-group">

                        <label for="shop-sort">Sort By:</label>

                        <select id="shop-sort">
                            <option value="default">Default</option>
                            <option value="low-high">Price: Low to High</option>
                            <option value="high-low">Price: High to Low</option>
                        </select>

                    </div>


                    <div class="shop-filter-group">

                        <label for="shop-class">Class(es):</label>

                        <select id="shop-class">
                            <option value="all">All</option>
                        </select>

                    </div>

                </div>

            </div>


            <!-- SHOP ITEM GRID -->
            <section class="shop-items">

                <div id="shop-item-grid" class="shop-item-grid">

                    <!-- TEMPORARY SAMPLE ITEMS WILL BE DISPLAYED HERE -->

                </div>

                <p id="shop-no-results" class="shop-no-results" hidden>
                    No equipment matches your filters.
                </p>

            </section>

        </section>

    </main>

</div>


<!-- JAVASCRIPT -->
<script>

// ========================================
// TEMPORARY SHOP DATA
// These examples will eventually come
// from the database.
// ========================================

const shopItems = [

    {
        id: 1,
        name: "Wooden Bow",
        category: "Weapon",
        price: 50,
        image: "",
        durability: 40,
        attackPower: 5,
        attackSpeed: 6,
        defense: 0,
        class: "Archer"
    },

    {
        id: 2,
        name: "Rune Sword",
        category: "Weapon",
        price: 500,
        image: "",
        durability: 90,
        attackPower: 15,
        attackSpeed: 35,
        defense: 5,
        class: "Swordman"
    },

    {
        id: 3,
        name: "Dark Paladin Armor",
        category: "Armor",
        price: 990,
        image: "",
        durability: 80,
        attackPower: 0,
        attackSpeed: 0,
        defense: 60,
        class: "Swordman"
    },

    {
        id: 4,
        name: "Infernal Saber",
        category: "Weapon",
        price: 1300,
        image: "",
        durability: 70,
        attackPower: 35,
        attackSpeed: 40,
        defense: 15,
        class: "Swordman"
    },

    {
        id: 5,
        name: "Radiant Divine Spear",
        category: "Weapon",
        price: 1500,
        image: "",
        durability: 40,
        attackPower: 15,
        attackSpeed: 55,
        defense: 30,
        class: "Spearman"
    },

    {
        id: 6,
        name: "Crossbow",
        category: "Weapon",
        price: 1500,
        image: "",
        durability: 60,
        attackPower: 55,
        attackSpeed: 2,
        defense: 0,
        class: "Archer"
    },

    {
        id: 7,
        name: "Example Ring",
        category: "Item",
        price: 250,
        image: "",
        durability: 50,
        attackPower: 5,
        attackSpeed: 5,
        defense: 5,
        class: "N/A"
    },

    {
        id: 8,
        name: "Example Amulet",
        category: "Item",
        price: 400,
        image: "",
        durability: 60,
        attackPower: 10,
        attackSpeed: 0,
        defense: 10,
        class: "N/A"
    }

];


// ========================================
// PAGE ELEMENTS
// ========================================

const shopGrid = document.getElementById("shop-item-grid");

const categoryButtons = document.querySelectorAll(
    ".shop-category-button"
);

const sortSelect = document.getElementById("shop-sort");

const classSelect = document.getElementById("shop-class");

const searchInput = document.getElementById("shop-search");

const noResults = document.getElementById("shop-no-results");


// ========================================
// POPULATE CLASS FILTER
// ========================================

const availableClasses = [
    ...new Set(
        shopItems
            .map(item => item.class)
            .filter(itemClass => itemClass !== "N/A")
    )
];

availableClasses.sort();

availableClasses.forEach(itemClass => {

    const option = document.createElement("option");

    option.value = itemClass;
    option.textContent = itemClass;

    classSelect.appendChild(option);

});


// ========================================
// CURRENT FILTER SETTINGS
// ========================================

let selectedCategory = "all";


// ========================================
// CREATE SHOP ITEM CARD
// ========================================

function createShopCard(item) {

    const card = document.createElement("article");

    card.className = "shop-item-card";


    // ITEM HEADER

    const header = document.createElement("div");

    header.className = "shop-item-header";


    const name = document.createElement("h3");

    name.textContent = item.name;


    const price = document.createElement("span");

    price.className = "shop-item-price";

    price.textContent = `${item.price}g`;


    header.appendChild(name);

    header.appendChild(price);


    // ITEM INFORMATION

    const information = document.createElement("div");

    information.className = "shop-item-information";


    // ITEM IMAGE OR PLACEHOLDER

    const imageContainer = document.createElement("div");

    imageContainer.className = "shop-item-image";


    if (item.image) {

        const image = document.createElement("img");

        image.src = item.image;

        image.alt = item.name;

        imageContainer.appendChild(image);

    } else {

        const placeholder = document.createElement("span");

        placeholder.textContent = "Item Image";

        imageContainer.appendChild(placeholder);

    }


    // ITEM STATISTICS

    const statistics = document.createElement("div");

    statistics.className = "shop-item-statistics";


    const attributes = [

        ["Durability", item.durability],
        ["Attack Power", item.attackPower],
        ["Attack Speed", item.attackSpeed],
        ["Defense", item.defense],
        ["Class", item.class || "N/A"]

    ];


    attributes.forEach(([label, value]) => {

        const stat = document.createElement("p");

        const statName = document.createElement("span");

        statName.textContent = `${label}: `;


        const statValue = document.createElement("strong");

        statValue.textContent = value;


        stat.appendChild(statName);

        stat.appendChild(statValue);

        statistics.appendChild(stat);

    });


    information.appendChild(imageContainer);

    information.appendChild(statistics);


    // ASSEMBLE CARD

    card.appendChild(header);

    card.appendChild(information);


    return card;

}


// ========================================
// FILTER AND SORT SHOP ITEMS
// ========================================

function updateShop() {

    let filteredItems = [...shopItems];


    // CATEGORY FILTER

    if (selectedCategory !== "all") {

        filteredItems = filteredItems.filter(
            item => item.category === selectedCategory
        );

    }


    // CLASS FILTER

    const selectedClass = classSelect.value;

    if (selectedClass !== "all") {

        filteredItems = filteredItems.filter(
            item => item.class === selectedClass
        );

    }


    // SEARCH FILTER

    const searchTerm = searchInput.value.trim().toLowerCase();

    if (searchTerm) {

        filteredItems = filteredItems.filter(item =>

            item.name.toLowerCase().includes(searchTerm)

        );

    }


    // PRICE SORTING

    if (sortSelect.value === "low-high") {

        filteredItems.sort(
            (a, b) => a.price - b.price
        );

    }

    else if (sortSelect.value === "high-low") {

        filteredItems.sort(
            (a, b) => b.price - a.price
        );

    }


    // DISPLAY RESULTS

    shopGrid.replaceChildren();

    filteredItems.forEach(item => {

        shopGrid.appendChild(createShopCard(item));

    });


    // NO RESULTS MESSAGE

    noResults.hidden = filteredItems.length !== 0;

}


// ========================================
// CATEGORY BUTTON EVENTS
// ========================================

categoryButtons.forEach(button => {

    button.addEventListener("click", () => {

        categoryButtons.forEach(categoryButton => {

            categoryButton.classList.remove("active");

        });

        button.classList.add("active");

        selectedCategory = button.dataset.category;

        updateShop();

    });

});


// ========================================
// FILTER EVENTS
// ========================================

sortSelect.addEventListener("change", updateShop);

classSelect.addEventListener("change", updateShop);

searchInput.addEventListener("input", updateShop);


// PREVENT SEARCH FORM FROM RELOADING PAGE

document.querySelector(".search-bar").addEventListener("submit", event => {

    event.preventDefault();

    updateShop();

});


// ========================================
// INITIAL SHOP DISPLAY
// ========================================

updateShop();


</script>

</body>
</html>
