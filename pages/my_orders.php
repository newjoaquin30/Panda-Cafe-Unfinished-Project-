<?php 
    session_start();
    require_once "../components/model/connection.php";
    require_once "../components/model/auth.php";

    // Order Table Function
    $stmt = $conn->prepare("SELECT id, item, price, quantity, (price * quantity) AS total FROM `order-table` WHERE user_email = :email ORDER BY `ordered-at` DESC");
    $stmt->execute([":email" => $_SESSION["email"]]);
    $orders = $stmt->fetchAll();

    if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["delete-button"])){
        $stmt = $conn->prepare("DELETE FROM `order-table` WHERE id = :id AND user_email = :email");
        $stmt->execute([
            ":id" => (int) $_GET["delete-button"], 
            ":email" => $_SESSION["email"]
        ]);

        header("Location: my_orders.php");
        exit;
    }

    // Product Table Function
    $stmt = $conn->prepare("SELECT id, item, price, quantity, (price * quantity) AS total FROM `product-table` WHERE user_email = :email ORDER BY `ordered_at` DESC");
    $stmt->execute([":email" => $_SESSION["email"]]);
    $products = $stmt->fetchAll();

    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete-button-1"])){
        $stmt = $conn->prepare("DELETE FROM `product-table` WHERE id = :id AND user_email = :email");
        $stmt->execute([
            ":id" => (int) $_POST["delete-button-1"], 
            ":email" => $_SESSION["email"]
        ]);

        header("Location: my_orders.php");
        exit;
    }

    $ordersTotal = array_sum(array_column($orders, "total"));
    $productsTotal = array_sum(array_column($products, "total"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/orders.css">
    <title>My Orders -- Panda Cafe</title>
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
                    <li class="nav-link selected"><a href="my_orders.php"><span class="icon"><ion-icon name="clipboard-outline"></ion-icon></span> My Orders</a></li>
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

    <main class="my-orders-container">
        <header class="my-orders-contents">
            <h2 class="order-title">View your Order</h2>

            <div class="order-box">
                <h3 class="order-title">My Orders</h3>
                <div class="line"></div>

                <div class="order">
                    <div class="cards">
                        <table>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                            <?php if($orders): ?>
                                <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($order["item"]) ?></td>
                                        <td>Php <?= number_format($order["price"]) ?></td>
                                        <td><?= (int) $order["quantity"] ?></td>
                                        <td>Php <?= number_format($order["total"]) ?></td>
                                        <td>
                                            <form action="my_orders.php" method="get" onsubmit="return confirm('Remove item?')">
                                                <input type="hidden" name="delete-button" value="<?= (int) $order["id"]; ?>">
                                                <button class="delete" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td class="none" colspan="5">You have no orders yet!</td>
                                </tr>
                            <?php endif; ?>
                        </table>
                        <p class="total-price">Total Price: <?= number_format($ordersTotal, 2); ?></p>
                        <?php if($orders): ?>
                        <form action="submit_order.php" method="post" onsubmit="return confirm('Submit Order?')">
                            <button class="order-submit" type="submit">Submit Order</button>
                        </form>
                        <?php endif; ?>
                        <?php if(isset($_SESSION["message"])): ?>
                            <p class="message"><?= htmlspecialchars($_SESSION["message"]) ?></p>
                            <?php unset($_SESSION["message"]) ?>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </header>

        <section class="products-container">
            <h3 class="product-title">My Products</h3>
            <div class="line"></div>

            <div class="products">
                <div class="card">
                    <table>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                        <?php if($products): ?>
                            <?php foreach($products as $product): ?>
                                <tr>
                                    <td><?= htmlspecialchars($product["item"]); ?></td>    
                                    <td>Php <?= number_format($product["price"]); ?></td>    
                                    <td><?= (int) $product["quantity"]; ?></td>    
                                    <td>Php <?= number_format($product["total"]); ?></td>
                                    <td>
                                        <form action="my_orders.php" method="post" onsubmit="return confirm('Remove product item?')">
                                            <input type="hidden" name="delete-button-1" value="<?= (int) $product["id"]; ?>">
                                            <button class="delete" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <td class="none" colspan="5">No products yet!</td>
                            <?php endif ?>
                    </table>
                    <p class="total-price">Total Price: <?= number_format($productsTotal, 2); ?></p>
                    <?php if($products): ?>
                        <form action="submit_product.php" method="post" onsubmit="return confirm('Submit Order?')">
                            <button class="order-submit" type="submit">Submit Order</button>
                        </form>
                        <?php endif; ?>
                        <?php if(isset($_SESSION["product_message"])): ?>
                            <p class="message"><?= htmlspecialchars($_SESSION["product_message"]) ?></p>
                            <?php unset($_SESSION["product_message"]) ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>


    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>