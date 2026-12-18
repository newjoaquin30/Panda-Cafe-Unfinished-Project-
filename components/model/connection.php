<?php
    $config = require __DIR__ . "/config.php";
    $db = $config["db"];

    try{
        $conn = new PDO(
            "mysql:host={$db["host"]};dbname={$db["name"]};charset=utf8mb4",
            $db["user"],
            $db["pass"]
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }catch(PDOException $e){
        error_log("DB connection failed: " . $e->getMessage());
        http_response_code(500);
        exit("Could not connect to the database. Check components/model/config.php.");
    }
?>
