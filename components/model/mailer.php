<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require_once __DIR__ . "/../../PHPMailer/src/Exception.php";
    require_once __DIR__ . "/../../PHPMailer/src/PHPMailer.php";
    require_once __DIR__ . "/../../PHPMailer/src/SMTP.php";

    // Sends the order confirmation. Returns true on success, false on failure.
    function send_order_email(string $toEmail, string $toName, array $rows, float $total): bool{
        $mailCfg = (require __DIR__ . "/config.php")["mail"];

        $html = "";
        foreach($rows as $r){
            $html .= "<tr>
                <td>" . htmlspecialchars($r["item"]) . "</td>
                <td>Php " . number_format($r["price"], 2) . "</td>
                <td>" . (int) $r["quantity"] . "</td>
                <td>Php " . number_format($r["total"], 2) . "</td>
            </tr>";
        }

        $mail = new PHPMailer(true);
        try{
            $mail->isSMTP();
            $mail->Host       = $mailCfg["host"];
            $mail->SMTPAuth   = true;
            $mail->Username   = $mailCfg["username"];
            $mail->Password   = $mailCfg["password"];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $mailCfg["port"];

            $mail->setFrom($mailCfg["from"], $mailCfg["from_name"]);
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = "Your Panda Cafe Order";
            $mail->Body    = "<h2>Thank you for your order!</h2>
                <table border='1' cellpadding='8' cellspacing='0'>
                    <tr><th>Item</th><th>Price</th><th>Quantity</th><th>Total</th></tr>
                    $html
                </table>
                <h3>Total Price: Php " . number_format($total, 2) . "</h3>";

            $mail->send();
            return true;
        }catch(Exception $e){
            error_log("Order email failed: " . $mail->ErrorInfo);
            return false;
        }
    }
?>
