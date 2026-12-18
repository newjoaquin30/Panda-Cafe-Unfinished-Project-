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
    <link rel="stylesheet" href="../css/shop.css">
    <title>Shop -- Panda Cafe</title>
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
                    <li class="nav-link"><a href="products.php"><span class="icon"><ion-icon name="cart-outline"></ion-icon></span> Products</a></li>
                    <li class="nav-link selected"><a href="shop.php"><span class="icon"><ion-icon name="bag-outline"></ion-icon></span> Shop</a></li>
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

    <main class="shop-container">
        <header class="shop-contents">
            <h2 class="shop-title">Shop</h2>
            <p class="text">We accept any type of discount that you would apply before checkout.</p>

            <div class="senior">
                <h3 class="senior-title">Senior Citizen</h3>
                <div class="card">
                    <h3 class="senior-text">Senior Discount</h3>
                    <ul class="lists">
                        <li class="list">25% Discount Rate</li>
                        <li class="list">Senior Citizen ID needed</li>
                        <li class="list">No charge fee</li>
                    </ul>
                </div>
            </div>

            <div class="student">
                <h3 class="senior-title">Student</h3>
                <div class="card">
                    <h3 class="senior-text">Student Discount</h3>
                    <ul class="lists">
                        <li class="list">20% Discount Rate</li>
                        <li class="list">School ID needed</li>
                        <li class="list">No charge fee</li>
                    </ul>
                </div>
            </div>
        </header>
    </main>


    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>