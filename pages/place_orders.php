<?php
    session_start();
    require_once "../components/model/connection.php";
    require_once "../components/model/auth.php";

    if(!empty($_GET["item"])){
        $email = $_SESSION["email"];
        $item = trim($_GET["item"]);
        $quantity = min(99, max(1, (int)($_GET["quantity"] ?? 1)));

        // The price always comes from the database, never from the browser.
        $find = $conn->prepare("SELECT price FROM `catalog-table` WHERE type = 'menu' AND item = ?");
        $find->execute([$item]);
        $price = $find->fetchColumn();

        if($price !== false){
            // One row per (user, item): adding it again just increases the quantity.
            $stmt = $conn->prepare("INSERT INTO `order-table` (user_email, item, price, quantity) VALUES (?, ?, ?, ?)
                                    ON DUPLICATE KEY UPDATE quantity = LEAST(quantity + VALUES(quantity), 99), price = VALUES(price)");
            $stmt->execute([$email, $item, $price, $quantity]);
        }

        header("Location: dashboard.php");
        exit;
    }
?>
