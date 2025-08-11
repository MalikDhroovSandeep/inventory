<?php
session_start();
include("connect/connect.php");
include("actions/activity.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>


    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/dashboard.css?v=4">
    <link rel="stylesheet" href="css/database.css">

</head>

<body>

    <aside class=" sidebar">
        <div class="logo"></div>
        <h2>Admin Portal</h2>
        <nav>
            <ul>
                <li><a href="dashboard.php"><span class="material-symbols-outlined">dashboard</span>Dashboard</a></li>
                <li><a href="inventory.php"><span class="material-symbols-outlined">inventory_2</span>Inventory</a></li>
                <li><a href="settings.php"><span class="material-symbols-outlined">settings</span>Settings</a></li>
                <li><a href="index.php"><span class="material-symbols-outlined">logout</span>Log out</a></li>
            </ul>
        </nav>
    </aside>


    <main class="main-content">
        <div class="main-container">


            <header class="label">
                <h4>Inventory Management System</h4>
            </header>


            <section class="card-container">
                <div class="card">
                    <img src="assets/book.png" alt="Books" class="png">
                    <h4>Total Books</h4>
                    <p><?= $totalBooks; ?></p>
                </div>

                <div class="card">
                    <img src="assets/writer.png" alt="Authors" class="png">
                    <h4>Authors</h4>
                    <p><?= $totalAuthors; ?></p>
                </div>

                <div class="card">
                    <img src="assets/publishing.png" alt="Publishers" class="png">
                    <h4>Publishers</h4>
                    <p><?= $totalPublishers; ?></p>
                </div>

                <div class="card">
                    <img src="assets/genre.png" alt="Genres" class="png">
                    <h4>Genres</h4>
                    <p><?= $totalGenres; ?></p>
                </div>
            </section>


        </div>
    </main>
</body>

</html>