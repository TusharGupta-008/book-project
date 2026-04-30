<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<link rel="stylesheet" href="style.css">

<!-- NAVBAR -->
<div class="navbar">
    <div><b>📚 My Book System</b></div>
    <div>
        <a href="home.php">Home</a>
        <a href="add.php">Add</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <!-- TOP CARD -->
    <div class="card">
        <h2>Welcome <?php echo $_SESSION['username']; ?></h2>

        <a href="add.php" class="btn btn-success">Add Book</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <!-- TABLE SECTION -->
    <div class="table-container">
        <h3>Book List</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Book</th>
                <th>Author</th>
                <th>Rating</th>
                <th>Action</th>
            </tr>

            <?php
            $result = $conn->query("SELECT * FROM books");
            $count = 1;

            while($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>".$count++."</td>
                    <td>{$row['book_name']}</td>
                    <td>{$row['author']}</td>
                    <td>{$row['rating']}</td>
                    <td>
                        <a href='edit.php?id=".$row['id']."' class='btn btn-primary'>Edit</a>
                        <a href='delete.php?id=".$row['id']."' class='btn btn-danger'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>

</div>
