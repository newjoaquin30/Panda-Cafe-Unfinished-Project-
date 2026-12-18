<?php
    session_start();
    require_once "../components/model/connection.php";
    require_once "../components/model/auth.php";

    if(!empty($_GET["item-title"])){
        $email = $_SESSION["email"];
        $item = trim($_GET["item-title"]);
        $quantity = min(99, max(1, (int)($_GET["quantity"] ?? 1)));

        // The price always comes from the database, never from the browser.
        $find = $conn->prepare("SELECT price FROM `catalog-table` WHERE type = 'product' AND item = ?");
        $find->execute([$item]);
        $price = $find->fetchColumn();

        if($price !== false){
            $stmt = $conn->prepare("INSERT INTO `product-table` (user_email, item, price, quantity) VALUES (?, ?, ?, ?)
                                    ON DUPLICATE KEY UPDATE quantity = LEAST(quantity + VALUES(quantity), 99), price = VALUES(price)");
            $stmt->execute([$email, $item, $price, $quantity]);
        }

        header("Location: products.php");
        exit;
    }
?>
