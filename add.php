<?php
include 'db.php';

if(isset($_POST['submit'])) {
    $name = $_POST['book_name'];
    $author = $_POST['author'];
    $rating = $_POST['rating'];

    $sql = "INSERT INTO books (book_name, author, rating)
            VALUES ('$name', '$author', '$rating')";

    if($conn->query($sql)) {
       header("Location: home.php");
        exit();
    }
}
?>

<div class="navbar">
    <div><b>📚 My Book System</b></div>
    <div>
        <a href="home.php">Home</a>
        <a href="add.php">Add</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<link rel="stylesheet" href="style.css">

<div class="container">
    <div class="card">
        <h2>Add New Book</h2>

        <form method="post">
            <input type="text" name="book_name" placeholder="Enter book name" required>
            <input type="text" name="author" placeholder="Enter author name" required>
            <input type="number" name="rating" placeholder="Rating (1-5)" required>

            <br>
            <button class="btn btn-success" name="submit">Add Book</button>
            <a href="home.php" class="btn btn-primary">Back</a>
        </form>
    </div>
</div>
