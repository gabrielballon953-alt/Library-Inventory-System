<?php
require 'config.php';
include 'navbar.php'; // Include navigation menu only once

// Check if user is logged in (already handled in navbar.php)
// ...

$message = '';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
    if (mysqli_num_rows($result) > 0) {
        $book = mysqli_fetch_assoc($result);
    } else {
        header("Location: records.php"); // Redirect to records if book not found
        exit();
    }
} else {
    header("Location: records.php"); // Redirect to records if id invalid
    exit();
}

// Handle form submission
if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $published_date = $_POST['published_date'];
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);

    if (!empty($title) && !empty($author)) {
        mysqli_query($conn, "UPDATE books SET title='$title', author='$author', published_date='$published_date', genre='$genre' WHERE id=$id");
        header("Location: records.php"); // Redirect to records after update
        exit();
    } else {
        $message = "Title and Author are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book - Library Inventory System</title>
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
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
        }
        .back-link a {
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Book</h2>
        <?php if ($message) echo "<div class='message'>$message</div>"; ?>
        <form method="post" action="">
            <input type="text" name="title" placeholder="Book Title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
            <input type="text" name="author" placeholder="Author" value="<?php echo htmlspecialchars($book['author']); ?>" required>
            <input type="date" name="published_date" value="<?php echo $book['published_date']; ?>">
            <input type="text" name="genre" placeholder="Genre" value="<?php echo htmlspecialchars($book['genre']); ?>">
            <button type="submit" name="update">Update Book</button>
        </form>
        <div class="back-link">
            <a href="records.php">Back to Records</a>
        </div>
    </div>
</body>
</html>
