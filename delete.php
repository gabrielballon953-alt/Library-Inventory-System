<?php
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Check if 'id' is provided and numeric
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Delete the book
    mysqli_query($conn, "DELETE FROM books WHERE id=$id");
}

// After deletion, redirect to records page
header("Location: records.php");
exit();
?>
