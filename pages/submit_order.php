<?php
    session_start();
    require_once "../components/model/connection.php";
    require_once "../components/model/auth.php";
    require_once "../components/model/checkout.php";
    require_once "../components/model/mailer.php";

    // Save the order permanently and empty the cart (one transaction).
    $orders = checkout_cart($conn, $_SESSION["email"], "menu");

    if(!$orders){
        header("Location: my_orders.php");
        exit;
    }

    // The order is already saved; the email is just a confirmation.
    $total = array_sum(array_column($orders, "total"));
    $sent = send_order_email($_SESSION["email"], $_SESSION["fname"], $orders, (float) $total);

    $_SESSION["message"] = $sent ? "Order sent to your email!" : "Order saved, but we could not send the email.";

    header("Location: my_orders.php");
    exit;
?>
