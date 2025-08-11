<?php
include("../connect/connect.php");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (isset($_GET["deleteid"])) {
    $id = $_GET['deleteid'];

    
    $sql = "DELETE FROM inventory WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        
        die("Failed to delete" . mysqli_error($conn));
    } else {
        
        header("Location: ../inventory.php");
        exit(); 
    }
}
