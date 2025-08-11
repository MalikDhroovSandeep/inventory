<?php
include("connect/connect.php");

function getCount($conn, $column, $distinct = false)
{
    $col = $distinct ? "COUNT(DISTINCT $column)" : "COUNT(*)";
    $sql = "SELECT $col as total FROM inventory";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        return $row['total'];
    }
    return 0;
}

$totalBooks = getCount($conn, '*');
$totalAuthors = getCount($conn, 'author', true);
$totalPublishers = getCount($conn, 'publisher', true);
$totalGenres = getCount($conn, 'genre', true);

$conn->close();
