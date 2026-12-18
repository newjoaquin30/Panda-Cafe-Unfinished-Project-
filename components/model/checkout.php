<?php
    // Shared checkout logic for submit_order.php (type "menu") and
    // submit_product.php (type "product").
    //
    // 1. Copies the user's cart rows into `order-history` (permanent record)
    // 2. Empties the cart
    // Both happen in one transaction: either everything is saved or nothing is.
    // Returns the rows that were checked out (empty array if the cart was empty).
    function checkout_cart(PDO $conn, string $email, string $type): array{
        $table = $type === "menu" ? "order-table" : "product-table";

        $conn->beginTransaction();
        try{
            $stmt = $conn->prepare("SELECT item, price, quantity, (price * quantity) AS total FROM `$table` WHERE user_email = ? FOR UPDATE");
            $stmt->execute([$email]);
            $rows = $stmt->fetchAll();

            if(!$rows){
                $conn->rollBack();
                return [];
            }

            $batch = bin2hex(random_bytes(16));
            $ins = $conn->prepare("INSERT INTO `order-history` (batch_id, user_email, type, item, price, quantity) VALUES (?, ?, ?, ?, ?, ?)");
            foreach($rows as $r){
                $ins->execute([$batch, $email, $type, $r["item"], $r["price"], $r["quantity"]]);
            }

            $conn->prepare("DELETE FROM `$table` WHERE user_email = ?")->execute([$email]);
            $conn->commit();
            return $rows;
        }catch(Throwable $e){
            $conn->rollBack();
            throw $e;
        }
    }
?>
