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
    <link rel="stylesheet" href="../css/dashboard.css">
    <title>Dashboard -- Panda Cafe</title>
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
                    <li class="nav-link selected"><a href="dashboard.php"><span class="icon"><ion-icon name="home-outline"></ion-icon></span> Dashboard</a></li>
                    <li class="nav-link"><a href="my_orders.php"><span class="icon"><ion-icon name="clipboard-outline"></ion-icon></span> My Orders</a></li>
                    <li class="nav-link"><a href="products.php"><span class="icon"><ion-icon name="cart-outline"></ion-icon></span> Products</a></li>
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
                <input type="search" name="search-bar" id="search-history" placeholder="Search coffees...">
            </div>

            <div class="logout">
                <ion-icon name="notifications"></ion-icon>
                <ion-icon name="chatbox-ellipses"></ion-icon>

                <p class="user-name"><?php echo $_SESSION["fname"]; ?></p>

                <a href="../logout.php">Logout</a>
            </div>
        </nav>
    </div>

    <main class="dashboard-container">
        <header class="dashboard-contents">
            <h2 class="welcome" id="greetings"></h2>

        <div class="cards">    
            <div class="recommendations">
                <h3 class="recommendation-title">Recommendations</h3>
                <div class="line"></div>

                <!-- Pre-added Menus -->
                <div class="coffees">
                    <div class="card">
                        <div class="image">
                            <img src="../img/cafe-images/cappuccino.png" alt="">
                        </div>
                        <h3 class="cappuccino">Cappuccino Coffee</h3>
                        <p class="price">Php 100</p>
                        <form action="place_orders.php" method="GET">
                            <input type="hidden" name="item" value="Cappuccino Coffee">
                            <input type="hidden" name="price" value="100">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="../img/cafe-images/iced_coffee.png" alt="">
                        </div>
                        <h3 class="cappuccino">Iced Coffee</h3>
                        <p class="price">Php 150</p>
                        <form action="place_orders.php" method="GET">
                            <input type="hidden" name="item" value="Iced Coffee">
                            <input type="hidden" name="price" value="150">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="../img/cafe-images/matcha.png" alt="">
                        </div>
                        <h3 class="cappuccino">Matcha Coffee</h3>
                        <p class="price">Php 120</p>
                        <form action="place_orders.php" method="GET">
                            <input type="hidden" name="item" value="Matcha Coffee">
                            <input type="hidden" name="price" value="120">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="../img/cafe-images/brew.png" alt="">
                        </div>
                        <h3 class="cappuccino">Cold Brew</h3>
                        <p class="price">Php 140</p>
                        <form action="place_orders.php" method="GET">
                            <input type="hidden" name="item" value="Cold Brew">
                            <input type="hidden" name="price" value="140">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="imagw">
                            <img src="../img/cafe-images/croissant.png" alt="">
                        </div>
                        <h3 class="cappuccino">Croissant</h3>
                        <p class="price">Php 80</p>
                        <form action="place_orders.php" method="GET">
                            <input type="hidden" name="item" value="Croissant">
                            <input type="hidden" name="price" value="80">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="../img/cafe-images/espresso.png" alt="">
                        </div>
                        <h3 class="cappuccino">Espresso</h3>
                        <p class="price">Php 210</p>
                        <form action="place_orders.php" method="GET">
                            <input type="hidden" name="item" value="Espresso">
                            <input type="hidden" name="price" value="210">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="../img/cafe-images/iced_mocha.png" alt="">
                        </div>
                        <h3 class="cappuccino">Iced Mocha</h3>
                        <p class="price">Php 110</p>
                        <form action="place_orders.php" method="GET">
                            <input type="hidden" name="item" value="Iced Mocha">
                            <input type="hidden" name="price" value="110">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                    <div class="card">
                        <div class="image">
                            <img src="../img/cafe-images/americano (1).png" alt="">
                        </div>
                        <h3 class="cappuccino">Americano</h3>
                        <p class="price">Php 130</p>
                        <form action="place_orders.php" method="GET">
                            <input type="hidden" name="item" value="Americano">
                            <input type="hidden" name="price" value="130">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                            <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="my-orders">
                <h3 class="order-title">My Orders <span class="logo-name"><span class="logo-icon">&#128060;</span> Panda Cafe</span></h3>
                <div class="line"></div>

                <div class="order-lists">
                    <?php 
                        $email = $_SESSION["email"];

                        $stmt = $conn->prepare("SELECT item, price, quantity FROM `order-table` WHERE user_email = ? ORDER BY id DESC");
                        $stmt->execute([$email]);
                        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if(count($orders) > 0){
                            foreach($orders as $rows){
                                echo "<p class='orders'>" . htmlspecialchars($rows["item"]) . " - Php " . $rows["price"] . " x " . $rows["quantity"] . "</p>";
                            }
                        }else{
                            echo "<p class='none'>No orders yet!</p>";
                        }
                    ?>
                </div>
            </div>
        </div>
        
        <div class="message-box">
            <h3 class="message-title">Get the good vibes started</h3>
            <div class="line"></div>

            <div class="text-message">
                <div class="icon">
                    <ion-icon name="cafe-outline"></ion-icon>
                </div>
                <div class="text">
                    <h3 class="message-text">Bring out the good vibes</h3>
                    <p class="text-message">Start the feeling of having a relaxing day off from work.</p>
                </div>
            </div>
        </div>

        <div class="food-category">
            <h3 class="food-title">Food</h3>
            <div class="line"></div>

            <div class="food">
                <div class="card">
                    <div class="image">
                        <img src="../img/cafe-images/bread-fish.png" alt="">
                    </div>
                    <h3 class="food-name">Bread Fish</h3>
                    <p class="price">Php 60</p>
                    <form action="place_orders.php" method="GET">
                        <input type="hidden" name="item" value="Bread Fish">
                        <input type="hidden" name="price" value="60">
                        <input type="number" name="quantity" value="1" min="1" max="99">
                        <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                    </form>
                </div>
                <div class="card">
                    <div class="image">
                        <img src="../img/cafe-images/cupcake.png" alt="">
                    </div>
                    <h3 class="food-name">Cupcake w/ Cherry</h3>
                    <p class="price">Php 90</p>
                    <form action="place_orders.php" method="GET">
                        <input type="hidden" name="item" value="Cupcake w/ Cherry">
                        <input type="hidden" name="price" value="90">
                            <input type="number" name="quantity" value="1" min="1" max="99">
                        <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                    </form>
                </div>
                <div class="card">
                    <div class="image">
                        <img src="../img/cafe-images/velvet.png" alt="" id="img">
                    </div>
                    <h3 class="food-name">Red Velvet Cake</h3>
                    <p class="price">Php 100</p>
                    <form action="place_orders.php" method="GET">
                        <input type="hidden" name="item" value="Red Velvet Cake">
                        <input type="hidden" name="price" value="100">
                        <input type="number" name="quantity" value="1" min="1" max="99">
                        <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                    </form>
                </div>
                <div class="card">
                    <div class="image">
                        <img src="../img/cafe-images/cinnamon.png" alt="">
                    </div>
                    <h3 class="food-name">Cinnamon Roll</h3>
                    <p class="price">Php 70</p>
                    <form action="place_orders.php" method="GET">
                        <input type="hidden" name="item" value="Cinnamon Roll">
                        <input type="hidden" name="price" value="70">
                        <input type="number" name="quantity" value="1" min="1" max="99">
                        <button class="place"><ion-icon name="cart-outline"></ion-icon> Place Order</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="menu-items">
            <h3 class="menu-title">Menu Category</h3>
            <div class="line"></div>

            <div class="beverages">
                <h3 class="bev">Beverages</h3>
                <ul class="bev-links">
                    <li class="link"><a href="">Espressos</a></li>
                    <li class="link"><a href="">Blended Brews</a></li>
                    <li class="link"><a href="">Homemade Brews</a></li>
                    <li class="link"><a href="">Coffee Specials</a></li>
                    <li class="link"><a href="">Coffee Shakes</a></li>
                    <li class="link"><a href="">On-the-Go Beverages</a></li>
                </ul>
                <div class="line"></div>

                <div class="foods">
                    <h3 class="food-title">Foods</h3>

                    <ul class="bev-links">
                        <li class="link"><a href="">Desserts</a></li>
                        <li class="link"><a href="">Pastries</a></li>
                        <li class="link"><a href="">Sandwiches</a></li>
                        <li class="link"><a href="">Cakes</a></li>
                        <li class="link"><a href="">Special Desserts</a></li>
                    </ul>
                </div>
            </div>
        </div>

        </header>
    </main>

    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
    <script>
        const greetings = [
            "Welcome back",
            "Greetings",
            "What's the vibe?",
            "Anything new?"
        ]

        // AI-Assisted: asked on how to display a random message when a user logs in
        const name = <?php echo json_encode($_SESSION["fname"] ?? "User", JSON_HEX_TAG); ?>;
        const randomIndex = Math.floor(Math.random() * greetings.length);
        document.getElementById("greetings").textContent = `${greetings[randomIndex]}, ${name}!`;
    </script>
</body>
</html>