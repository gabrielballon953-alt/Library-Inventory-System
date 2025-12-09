<?php
require 'config.php';
include 'navbar.php'; // Include the navigation menu

$message = '';

// Handle form submission
if (isset($_POST['add'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $published_date = $_POST['published_date'];
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);

    if (!empty($title) && !empty($author)) {
        mysqli_query($conn, "INSERT INTO books(title, author, published_date, genre) VALUES('$title', '$author', '$published_date', '$genre')");
        $message = "Book added successfully!";
    } else {
        $message = "Title and Author are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Book - Library Inventory System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
        }
        .container {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background: #4CAF50;
            color: #fff;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .message {
            text-align: center;
            color: green;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Book</h2>
        <?php if ($message) echo "<div class='message'>$message</div>"; ?>
        <form method="post" action="">
            <input type="text" name="title" placeholder="Book Title" required>
            <input type="text" name="author" placeholder="Author" required>
            <input type="date" name="published_date" placeholder="Published Date">
            <input type="text" name="genre" placeholder="Genre">
            <button type="submit" name="add">Add Book</button>
        </form>
    </div>
</body>
</html>
