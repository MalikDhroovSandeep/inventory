<?php
include("connect/connect.php"); 
session_start();


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);
    $confirm_password = filter_input(INPUT_POST, "confirm_password", FILTER_SANITIZE_SPECIAL_CHARS);

    
    if ($password !== $confirm_password) {
        $errormessage = "Passwords do not match.";
    } else {
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        
        $query = "INSERT INTO access (username, password) VALUES ('$username', '$hashed_password')";

        if (mysqli_query($conn, $query)) {
            $successmessage = "User registered successfully!";
            
            header('Location: index.php'); 
            exit();
        } else {
            $errormessage = "Error registering user: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/login.css?v=3">
    <link href="https:
</head>

<body>
    <form method="post" id="form-data" action="register.php">
        <h2 class="form-title">Register</h2>

        <input type="text" name="username" placeholder="Username" required autocomplete="on" class="data">
        <input type="password" name="password" placeholder="Password" required autocomplete="off" class="data">
        <input type="password" name="confirm_password" placeholder="Confirm Password" required autocomplete="off" class="data">

        
        <?php if (isset($errormessage)) : ?>
            <p class="error-message"><?= htmlspecialchars($errormessage) ?></p>
        <?php endif; ?>

        <?php if (isset($successmessage)) : ?>
            <p class="success-message"><?= htmlspecialchars($successmessage) ?></p>
        <?php endif; ?>

        <input type="submit" value="Register" name="submit">

        <div class="register-section">
            <p>Already have an account?</p>
            <a href="index.php" class="register-btn">Login Here</a>
        </div>
    </form>
</body>

</html>
