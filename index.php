<?php
require_once __DIR__ . '/config.php';
$conn = db_connect();

// fetch books
$sql = "SELECT * FROM books ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

// flash message
$msg = '';
if (!empty($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Library Book Tracker</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Library Book Tracker</h1>
    <?php if ($msg): ?>
        <div class="notice success"><?php echo $msg; ?></div>
    <?php endif; ?>
    <p><a href="add.php" class="btn">+ Add New Book</a></p>

    <table class="table">
        <thead>
            <tr>
                <th>Id</th>
                <th>Title</th>
                <th>Author</th>
                <th>Year Published</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['author']); ?></td>
                        <td><?php echo htmlspecialchars($row['year_published']); ?></td>
                        <td class="actions">
                            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this book?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No books found. Add your first book.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>
