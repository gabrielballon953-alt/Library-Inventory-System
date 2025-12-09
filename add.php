<?php
require 'config.php';
include 'navbar.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$message = '';

// Add new book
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

// Fetch all books
$books = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Book - Library Inventory System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        form input, form button {
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        form input[type="text"], form input[type="date"] {
            width: calc(50% - 12px);
        }
        form button {
            width: 100%;
            background: #4CAF50;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        form button:hover {
            background: #45a049;
        }
        .message {
            color: green;
            text-align: center;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        a {
            color: #007BFF;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .logout {
            text-align: right;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logout">
            Logged in as <b><?php echo $_SESSION['user']; ?></b> | <a href="logout.php">Logout</a>
        </div>

        <h2>Add New Book</h2>

        <?php if ($message) echo "<div class='message'>$message</div>"; ?>

        <form method="post" action="">
            <input type="text" name="title" placeholder="Book Title" required>
            <input type="text" name="author" placeholder="Author" required><br>
            <input type="date" name="published_date" placeholder="Published Date">
            <input type="text" name="genre" placeholder="Genre"><br>
            <button type="submit" name="add">Add Book</button>
        </form>

        <h2>Book Records</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Published Date</th>
                <th>Genre</th>
                <th>Actions</th>
            </tr>
            <?php while ($book = mysqli_fetch_assoc($books)) { ?>
            <tr>
                <td><?php echo $book['id']; ?></td>
                <td><?php echo $book['title']; ?></td>
                <td><?php echo $book['author']; ?></td>
                <td><?php echo $book['published_date']; ?></td>
                <td><?php echo $book['genre']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $book['id']; ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo $book['id']; ?>" onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
