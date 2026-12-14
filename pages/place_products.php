<?php
    session_start();
    require_once "../components/model/connection.php";

    if(!empty($_GET["item-title"]) && !empty($_GET["price-item"])){
        $email = $_SESSION["email"];
        $item = $_GET["item-title"];
        $price = $_GET["price-item"];
        $quantity = max(1, (int)($_GET["quantity"] ?? 1));
        
        $check = $conn->prepare("SELECT id FROM `product-table` WHERE user_email = ? AND item = ?");
        $check->execute([$email, $item]);
        $existing = $check->fetch(PDO::FETCH_ASSOC);
        
        if($existing){
            $stmt = $conn->prepare("UPDATE `product-table` SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$quantity, $existing["id"]]);
        }else{
            $stmt = $conn->prepare("INSERT INTO `product-table` (user_email, item, price, quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$email, $item, $price, $quantity]);
        }

        header("Location: products.php");
        exit;
    }
?>