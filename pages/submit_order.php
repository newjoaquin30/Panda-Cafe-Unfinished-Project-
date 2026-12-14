<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require_once "../components/model/connection.php";

    require_once "../PHPMailer/src/Exception.php";
    require_once "../PHPMailer/src/PHPMailer.php";
    require_once "../PHPMailer/src/SMTP.php";
    session_start();

    $stmt = $conn->prepare("SELECT item, price, quantity, (price * quantity) AS total FROM `order-table` WHERE user_email = :email");
    $stmt->execute([":email" => $_SESSION["email"]]);
    $orders = $stmt->fetchAll();

    if(!$orders){
        header("Location: my_orders.php");
        exit;
    }
    $ordersTotal = array_sum(array_column($orders, "total"));

    $rows = "";
    foreach($orders as $order){
        $rows .= "<tr>
            <td>" . htmlspecialchars($order["item"]) . "</td>
            <td>Php " . number_format($order["price"], 2) . "</td>
            <td>" . (int) $order["quantity"] . "</td>
            <td>Php " . number_format($order["total"], 2) . "</td>
        </tr>";
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;
        $mail->Username   = "joaquindeveloperwork@gmail.com";   // change this
        $mail->Password   = "aewh cipb izgr ipir";     // change this
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom("joaquinrafael30@gmail.com", "Panda Cafe");
        $mail->addAddress($_SESSION["email"], $_SESSION["fname"]);

        $mail->isHTML(true);
        $mail->Subject = "Your Panda Cafe Order";
        $mail->Body    = "<h2>Thank you for your order!</h2>
            <table border='1' cellpadding='8' cellspacing='0'>
                <tr><th>Item</th><th>Price</th><th>Quantity</th><th>Total</th></tr>
                $rows
            </table>
            <h3>Total Price: Php " . number_format($ordersTotal, 2) . "</h3>";

        $mail->send();
        $_SESSION["message"] = "Order sent to your email!";
    } catch (Exception $e) {
        error_log($mail->ErrorInfo);
        $_SESSION["message"] = "Could not send the email.";
    }

    $mail->send();

    $stmt = $conn->prepare("DELETE FROM `order-table` WHERE user_email = :email");
    $stmt->execute([":email" => $_SESSION["email"]]);
    $_SESSION["message"] = "Order sent to your email!";

    header("Location: my_orders.php");
    exit;
?>