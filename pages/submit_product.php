<?php
    session_start();
    require_once "../components/model/connection.php";
    require_once "../components/model/auth.php";
    require_once "../components/model/checkout.php";
    require_once "../components/model/mailer.php";

    // Save the order permanently and empty the cart (one transaction).
    $products = checkout_cart($conn, $_SESSION["email"], "product");

    if(!$products){
        header("Location: my_orders.php");
        exit;
    }

    // The order is already saved; the email is just a confirmation.
    $total = array_sum(array_column($products, "total"));
    $sent = send_order_email($_SESSION["email"], $_SESSION["fname"], $products, (float) $total);

    $_SESSION["product_message"] = $sent ? "Order sent to your email!" : "Order saved, but we could not send the email.";

    header("Location: my_orders.php");
    exit;
?>
