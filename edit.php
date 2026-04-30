<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM books WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])) {
    $name = $_POST['book_name'];
    $author = $_POST['author'];
    $rating = $_POST['rating'];

    $conn->query("UPDATE books SET 
        book_name='$name',
        author='$author',
        rating='$rating'
        WHERE id=$id");

    header("Location: home.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="navbar">
    <div><b>📚 My Book System</b></div>
    <div>
        <a href="home.php">Home</a>
        <a href="add.php">Add</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2>Edit Book</h2>

        <form method="post">
            <input type="text" name="book_name" value="<?php echo $book_name; ?>" required>
            <input type="text" name="author" value="<?php echo $author; ?>" required>
            <input type="number" name="rating" value="<?php echo $rating; ?>" required>

            <button class="btn btn-primary" name="update">Update</button>
            <a href="home.php" class="btn btn-danger">Cancel</a>
        </form>
    </div>
</div>
    <input type="submit" name="update" value="Update">
</form>
