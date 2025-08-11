<?php
session_start();
include("connect/connect.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST['submit'])) {
        $user = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
        $pass = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);

        $querylogin = "SELECT * FROM access WHERE username='$user'";
        $resultlogin = mysqli_query($conn, $querylogin);

        if (mysqli_num_rows($resultlogin) == 1) {
            $row = mysqli_fetch_assoc($resultlogin);

            if (password_verify($pass, $row['password'])) {
                $_SESSION['username'] = $user;
                header("Refresh: 2; url=dashboard.php");
                exit;
            } else {
                $errormessage = "Invalid Username or Password";
            }
        } else {
            $errormessage = "Invalid Username or Password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css?v=3">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body>
    <form method="post" id="form-data" action="index.php">
        <h2 class="form-title">Admin</h2>
        <input type="text" name="username" placeholder="Username" required autocomplete="on" class="data">
        <input type="password" name="password" placeholder="Password" required autocomplete="off" class="data">

        <?php if (isset($errormessage)) : ?>
            <p style="color: red; font-size: 14px;"><?= htmlspecialchars($errormessage) ?></p>
        <?php endif; ?>

        <input type="submit" value="Login" name="submit">

        <div class="register-section">
            <p>Don't have an account?</p>
            <a href="register.php" class="register-btn">Register Here</a>
        </div>
    </form>
</body>

</html>