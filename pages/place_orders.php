<?php
    session_start();
    require_once "../components/model/connection.php";
    
    if(!empty($_GET["item"]) && !empty($_GET["price"])){
        $email = $_SESSION["email"];
        $item = $_GET["item"];
        $price = $_GET["price"];
        $quantity = max(1, (int)($_GET["quantity"] ?? 1));

        $check = $conn->prepare("SELECT id FROM `order-table` WHERE user_email = ? AND item = ?");
        $check->execute([$email, $item]);
        $existing = $check->fetch(PDO::FETCH_ASSOC);

        if($existing){
            $stmt = $conn->prepare("UPDATE `order-table` SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$quantity, $existing["id"]]);
        }else{
            $stmt = $conn->prepare("INSERT INTO `order-table` (user_email, item, price, quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$email, $item, $price, $quantity]);
        }
        
        header("Location: dashboard.php");
        exit;
    }
?>