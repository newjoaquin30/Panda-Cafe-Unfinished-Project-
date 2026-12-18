<?php
    session_start();
    require_once "components/model/connection.php";

    // ---- Handle the sign-up form (runs before any HTML is sent) ----
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $fname = trim($_POST["fname"] ?? "");
        $mname = trim($_POST["mname"] ?? "");
        $lname = trim($_POST["lname"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $cpass = $_POST["cpass"] ?? "";

        if($fname === ""){
            $em = "First name is required.";
        }else if($mname === ""){
            $em = "Middle name is required.";
        }else if($lname === ""){
            $em = "Last name is required.";
        }else if($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)){
            $em = "A valid email is required.";
        }else if($password === ""){
            $em = "Password is required.";
        }else if(strlen($password) < 8){
            $em = "Password must be at least 8 characters.";
        }else if($password !== $cpass){
            $em = "Passwords do not match.";
        }else{
            try{
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO `register-table` (fname, mname, lname, email, password) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$fname, $mname, $lname, $email, $hash]);

                header("Location: login.php?success=" . urlencode("Your account has been created successfully!"));
                exit;
            }catch(PDOException $e){
                // 1062 = duplicate entry (email already registered)
                $em = ($e->errorInfo[1] ?? 0) == 1062 ? "User already taken." : "Something went wrong. Please try again.";
                if(($e->errorInfo[1] ?? 0) != 1062) error_log($e->getMessage());
            }
        }
        header("Location: register.php?error=" . urlencode($em));
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/register.css">
    <title>Register -- Panda Cafe</title>
</head>
<body>
    <div class="form-container">
        <div class="login-container">
            <div class="text-aside">
                <aside class="texts">
                    <h3 class="title-text">Great Times / Coffee Break / Better Moments</h3>
                    <h1 class="title"><span class="logo">&#128060;</span> <span class="name">Panda Cafe</span></h1>
                    <p class="text">A place for you to keep cozy and comfy during a busy day.</p>
                </aside>
            </div>

            <form action="register.php" method="post">
                <h3 class="title"><span class="logo">&#128060;</span> <span class="name">Panda Cafe</span></h3>
                <p class="text">Welcome dear user, sign up to start ordering some of our brewed, special <br> coffees.</p>
                <div class="line"></div>
                <?php if(isset($_GET["error"])){ ?>
                    <div class="error">
                        <ion-icon name="close-outline"></ion-icon><?= htmlspecialchars($_GET["error"]) ?><ion-icon name="close-outline"></ion-icon>
                    </div>
                <?php } ?>
                <label for="fname">First Name: </label><br>
                <input type="text" name="fname" id="mail"><br>
                <label for="mname">Middle Name: </label><br>
                <input type="text" name="mname" id="mail"><br>
                <label for="lname">Last Name: </label><br>
                <input type="text" name="lname" id="mail"><br>
                <label for="Email">Email: </label><br>
                <input type="email" name="email" id="mail" placeholder="example@gmail.com"><br>
                <label for="Password">Password: </label><br>
                <input type="password" name="password" id="pass"><br>
                <label for="Password">Confirm Password: </label><br>
                <input type="password" name="cpass" id="pass"><br>
                <button class="login" type="submit">Create account</button>
                <p class="acc">Already have an account? <a href="login.php">Sign in</a></p>
            </form>
        </div>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>
