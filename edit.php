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

<h2>Edit Book</h2>

<form method="post">
    Book Name: <input type="text" name="book_name" value="<?php echo $row['book_name']; ?>"><br><br>
    Author: <input type="text" name="author" value="<?php echo $row['author']; ?>"><br><br>
    Rating: <input type="number" name="rating" value="<?php echo $row['rating']; ?>"><br><br>

    <input type="submit" name="update" value="Update">
</form>