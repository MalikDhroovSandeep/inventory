<?php
$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "inventory-system";

$conn = new mysqli('localhost:3307', 'root', '', 'inventory_system');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error); 
};
