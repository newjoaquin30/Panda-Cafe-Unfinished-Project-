<?php
    session_start();
    require_once "components/model/connection.php";

    // ---- Handle the sign-in form (runs before any HTML is sent) ----
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if($email === ""){
            $em = "Email is required.";
        }else if($password === ""){
            $em = "Password is required.";
        }else{
            $stmt = $conn->prepare("SELECT * FROM `register-table` WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if($user && password_verify($password, $user["password"])){
                session_regenerate_id(true);
                $_SESSION["id"] = $user["id"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["fname"] = $user["fname"];
                $_SESSION["mname"] = $user["mname"];
                $_SESSION["lname"] = $user["lname"];
                header("Location: pages/dashboard.php");
                exit;
            }
            $em = "Incorrect email or password.";
        }
        header("Location: login.php?error=" . urlencode($em));
        exit;
    }

    $result = $conn->query("SELECT `email` FROM `register-table` ORDER BY `date-registered`");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <title>Login -- Panda Cafe</title>
</head>
<body>
    <div class="login-container">
        <div class="form-container">
            <form action="login.php" method="post">
                <h3 class="title"><span class="logo">&#128060;</span> <span class="name">Panda Cafe</span></h3>
                <p class="text">Welcome dear user, sign in to start ordering some of our brewed, special coffees.</p>
                <div class="line"></div>
                <?php if(isset($_GET["error"])){ ?>
                    <div class="error">
                        <ion-icon name="close-outline"></ion-icon><?= htmlspecialchars($_GET["error"]) ?><ion-icon name="close-outline"></ion-icon>
                    </div>
                <?php } ?>
                <label for="Email">Email: </label><br>
                <input type="email" name="email" id="mail" placeholder="example@gmail.com"><br>
                <label for="Password">Password: </label><br>
                <input type="password" name="password" id="pass"><br>
                <div class="other">
                    <p class="show"><input type="checkbox" name="check" id="show-password"> Show Password</p>
                    <p class="forgot"><a href="">Forgot Password?</a></p>
                </div>
                <button class="login" type="submit">Sign in</button>
                <p class="acc">Don't have an account? <a href="register.php">Sign up</a></p>

                <ul class="accounts">
                    <?php foreach($result as $row): ?>
                        <li class="accs" data-email="<?= htmlspecialchars($row["email"]) ?>">
                            <?= htmlspecialchars($row["email"]) ?>
                        </li>
                    <?php endforeach ?>
                </ul>
            </form>
        </div>

        <div class="text-aside">
            <aside class="texts">
                <h3 class="title-text">Great Times / Coffee Break / Better Moments</h3>
                <h1 class="title"><span class="logo">&#128060;</span> <span class="name">Panda Cafe</span></h1>
                <p class="text">A place for you to keep cozy and comfy during a busy day.</p>
            </aside>
        </div>
    </div>

    <script src="js/password_show.js"></script>
    <script src="js/select_accounts.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>
