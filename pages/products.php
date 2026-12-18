<?php
    session_start();
    require_once "../components/model/connection.php";
    require_once "../components/model/auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/products.css">
    <title>Products -- Panda Cafe</title>
</head>
<body>
    <div class="aside-nav">
        <aside class="sidenav">
            <div class="title-nav">
                <h3 class="name"><span class="logo">&#128060;</span> 
                    <span class="title">Panda Cafe
                        <span class="text">Cafe Shop System</span>
                    </span>
                </h3>

                <div class="help">
                    <ion-icon name="help-outline"></ion-icon>
                </div>
            </div>

            <div class="line"></div>

            <div class="sidenav-links">
                <ul class="nav">
                    <li class="nav-link"><a href="dashboard.php"><span class="icon"><ion-icon name="home-outline"></ion-icon></span> Dashboard</a></li>
                    <li class="nav-link"><a href="my_orders.php"><span class="icon"><ion-icon name="clipboard-outline"></ion-icon></span> My Orders</a></li>
                    <li class="nav-link selected"><a href="products.php"><span class="icon"><ion-icon name="cart-outline"></ion-icon></span> Products</a></li>
                    <li class="nav-link"><a href="shop.php"><span class="icon"><ion-icon name="bag-outline"></ion-icon></span> Shop</a></li>
                    <li class="nav-link"><a href="menu.php"><span class="icon"><ion-icon name="clipboard-outline"></ion-icon></span> Menu</a></li>
                </ul>

                <div class="line"></div>

                <div class="supports">
                    <ul class="support">
                        <li class="link"><a href="support.php"><span class="icon"><ion-icon name="headset-outline"></ion-icon></span> Contact</a></li>
                        <li class="link"><a href="settings.php"><span class="icon"><ion-icon name="cog-outline"></ion-icon></span> Settings</a></li>
                    </ul>
                </div>
            </div>

            <div class="account">
                <div class="line second"></div>

                <div class="account-details">
                    <img src="../img/profile.png" alt="">
                    <h3 class="user">
                        <div class="name-account">
                            <?php echo $_SESSION["fname"] ?>
                            <ion-icon name="ellipsis-vertical-outline"></ion-icon>
                        </div>
                        <p class="email"><?php echo $_SESSION["email"] ?></p>
                    </h3>
                </div>
            </div>
        </aside>
    </div>

    <div class="navigation-panel">
        <nav class="navigator-panel">
            <h3 class="main-nav">Dashboard Overview</h3>

            <div class="search">
                <input type="search" name="search-bar" id="search-history" placeholder="Search accessories...">
            </div>

            <div class="logout">
                <ion-icon name="notifications"></ion-icon>
                <ion-icon name="chatbox-ellipses"></ion-icon>

                <p class="user-name"><?php echo $_SESSION["fname"]; ?></p>

                <a href="../logout.php">Logout</a>
            </div>
        </nav>
    </div>

    <main class="products-container">
        <header class="products-content">
            <h2 class="prod-title">Products</h2>
            <p class="text">We offer souvenirs for decorations, and accessories.</p>

            <aside class="category-bar">
                <h3 class="cat-title">Categories</h3>
                <div class="line"></div>

                <div class="cats">
                    <a href="products.php">Hat Accessories</a>
                </div>
            </aside>
        </header>

        <section class="category-contents">
            <div class="category-hat active" id="hat">
                <div class="text-search">
                    <h3 class="hat-title">Hat Accessories</h3>
                    <input type="search" name="search-bar" id="" placeholder="Search hat accessories...">
                </div>
                <div class="line"></div>

                <div class="hats">
                    <div class="card">
                        <div class="hat-img">
                            <img src="../img/accessories-image/hat.png" alt="">
                        </div>
                        <h3 class="title">Christmas Hat</h3>
                        <p class="price">Php 200</p>
                        <form action="place_products.php" method="GET">
                            <input type="hidden" name="item-title" value="Christmas Hat">
                            <input type="hidden" name="price-item" value="220">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="hat-img">
                            <img src="../img/accessories-image/cap.png" alt="">
                        </div>
                        <h3 class="title">Baseball Cap</h3>
                        <p class="price">Php 150</p>
                        <form action="place_products.php" method="GET">
                            <input type="hidden" name="item-title" value="Baseball Cap">
                            <input type="hidden" name="price-item" value="200">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="hat-img">
                            <img src="../img/accessories-image/beanie.png" alt="">
                        </div>
                        <h3 class="title">Beanie Hat</h3>
                        <p class="price">Php 95</p>
                        <form action="place_products.php" method="GET">
                            <input type="hidden" name="item-title" value="Beanie">
                            <input type="hidden" name="price-item" value="95">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>


    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
    <script src="../js/page_navigation.js"></script>
</body>
</html>