<?php
session_start();
include("connect/connect.php");

if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $current_password = filter_input(INPUT_POST, "current_password", FILTER_SANITIZE_SPECIAL_CHARS);
    $new_password = filter_input(INPUT_POST, "new_password", FILTER_SANITIZE_SPECIAL_CHARS);
    $confirm_password = filter_input(INPUT_POST, "confirm_password", FILTER_SANITIZE_SPECIAL_CHARS);

    if ($new_password !== $confirm_password) {
        $errormessage = "New password and confirm password do not match.";
    } else {
        $username = $_SESSION['username'];

        $current_password = mysqli_real_escape_string($conn, $current_password);
        $new_password = mysqli_real_escape_string($conn, $new_password);
        $confirm_password = mysqli_real_escape_string($conn, $confirm_password);

        $query = "SELECT password FROM access WHERE username = '$username'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $stored_password = $row['password'];

            if (!password_verify($current_password, $stored_password)) {
                $errormessage = "Current password is incorrect.";
            } else {
                $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

                $update_query = "UPDATE access SET password = '$hashed_new_password' WHERE username = '$username'";
                if (mysqli_query($conn, $update_query)) {
                    $successmessage = "Password updated successfully. You will be redirected to the login page.";
                    header("Refresh: 3; url=index.php");
                    exit();
                } else {
                    $errormessage = "Error updating password.";
                }
            }
        } else {
            $errormessage = "User not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/settings.css?v=1">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
</head>

<body>
    <div class="sidebar">
        <div class="logo"></div>
        <h2>Admin Portal</h2>
        <ul>
            <li><a href="dashboard.php"><span class="material-symbols-outlined">dashboard</span>Dashboard</a></li>
            <li><a href="inventory.php"><span class="material-symbols-outlined">inventory_2</span>Inventory</a></li>
            <li><a href="settings.php"><span class="material-symbols-outlined">settings</span>Settings</a></li>
            <li><a href="index.php"><span class="material-symbols-outlined">logout</span>Log out</a></li>
        </ul>
    </div>

    <main class="main-content">
        <div class="settings-container">
            <div class="settings-section">
                <h2>Security Settings</h2>
                <div class="settings-info">
                    <p>Update your password to keep your account secure. Use a strong password with a mix of letters, numbers, and symbols.</p>
                </div>

                <form action="settings.php" method="post" class="settings-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" name="current_password" id="current_password" class="form-input" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" name="new_password" id="new_password" class="form-input" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-input" required>
                        </div>
                    </div>

                    <div class="settings-actions">
                        <button type="submit" name="submit" class="btn btn-save">Change Password</button>
                        <button type="reset" class="btn btn-cancel">Reset Form</button>
                    </div>
                </form>

                <?php if (isset($errormessage)) : ?>
                    <div class="settings-info" style="background-color: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--error-color);">
                        <p style="color: var(--error-color); margin: 0;"><?= htmlspecialchars($errormessage) ?></p>
                    </div>
                <?php endif; ?>

                <?php if (isset($successmessage)) : ?>
                    <div class="settings-info" style="background-color: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success-color);">
                        <p style="color: var(--success-color); margin: 0;"><?= htmlspecialchars($successmessage) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="js/main-settings.js"></script>
</body>

</html>