<?php
include("connect/connect.php");


if (isset($_GET['search'])) {
    $search = $_GET['search'];

    
    $searchsql = "SELECT * FROM inventory WHERE `title` LIKE '%$search%'";
    $searchresult = mysqli_query($conn, $searchsql);
}
