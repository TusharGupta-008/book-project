<?php
include 'db.php';

$id = $_GET['id'];

// STEP 1: Fetch existing data
$result = $conn->query("SELECT * FROM books WHERE id=$id");
$row = $result->fetch_assoc();

$book_name = $row['book_name'];
$author = $row['author'];
$rating = $row['rating'];

// STEP 2: Update logic
if (isset($_POST['update'])) {
    $book_name = $_POST['book_name'];
    $author = $_POST['author'];
    $rating = $_POST['rating'];

    $sql = "UPDATE books SET 
            book_name='$book_name',
            author='$author',
            rating='$rating'
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: home.php");
        exit();
    }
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
