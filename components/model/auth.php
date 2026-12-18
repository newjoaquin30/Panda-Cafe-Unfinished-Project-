<?php
    // Include after session_start() on every page that needs a logged-in user.
    if(empty($_SESSION["email"])){
        $base = str_contains($_SERVER["SCRIPT_NAME"], "/pages/") ? "../" : "";
        header("Location: {$base}login.php?error=" . urlencode("Please sign in first."));
        exit;
    }
?>
