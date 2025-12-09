<?php
// navbar.php
if (!isset($_SESSION)) {
    session_start();
}

// Redirect to login if user is not logged in
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<style>
/* Navigation Bar Styles */
.nav {
    background-color: #4CAF50;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px 20px;
    position: relative;
}

.nav .username {
    position: absolute;
    left: 20px;
    color: #fff;
    font-weight: bold;
}

.nav .menu-links {
    display: flex;
    gap: 15px;
}

.nav .menu-links a {
    color: #fff;
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 5px;
}

.nav .menu-links a:hover {
    background-color: #45a049;
}

/* Logout button on the right */
.nav .logout {
    position: absolute;
    right: 20px;
    background-color: #f44336;
    padding: 8px 15px;
    border-radius: 5px;
    color: #fff;
    text-decoration: none;
}

.nav .logout:hover {
    background-color: #d32f2f;
}
</style>

<div class="nav">
    <div class="username">Welcome, <?php echo $_SESSION['user']; ?></div>
    
    <div class="menu-links">
        <a href="dashboard.php">Home</a>
        <a href="addnewbook.php">Add New</a>
        <a href="records.php">Records</a>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</div>
