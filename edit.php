<?php
require_once __DIR__ . '/config.php';
$conn = db_connect();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php?msg=' . urlencode('Invalid book ID.'));
    exit;
}

// Fetch existing book
$selectQuery = "SELECT `id`, `title`, `author`, `year_published` FROM `books` WHERE `id` = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $selectQuery);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$book = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$book) {
    mysqli_close($conn);
    header('Location: index.php?msg=' . urlencode('Book not found.'));
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $year_published = trim($_POST['year_published'] ?? '');

    // Validation
    if ($title === '') { $errors[] = 'Title is required.'; }
    if ($author === '') { $errors[] = 'Author is required.'; }

    if (empty($errors)) {
        $year = ($year_published === '') ? null : (int)$year_published;

        // ✅ Use placeholders and prepared statement
        $updateQuery = "UPDATE `books` 
                        SET `title` = ?, `author` = ?, `year_published` = ? 
                        WHERE `id` = ?";
        $stmt = mysqli_prepare($conn, $updateQuery);

        if (!$stmt) {
            $errors[] = 'Database prepare failed: ' . mysqli_error($conn);
        } else {
            // 'ssii' = string, string, integer, integer
            mysqli_stmt_bind_param($stmt, 'ssii', $title, $author, $year, $id);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header('Location: index.php?msg=' . urlencode('Book updated successfully.'));
                exit;
            } else {
                $errors[] = 'Database execute failed: ' . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Book - Library Book Tracker</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Edit Book</h1>

    <?php if (!empty($errors)): ?>
        <div class="notice error">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-row">
            <label>Title *</label>
            <input type="text" name="title" 
                   value="<?php echo htmlspecialchars($_POST['title'] ?? $book['title']); ?>" 
                   required>
        </div>

        <div class="form-row">
            <label>Author *</label>
            <input type="text" name="author" 
                   value="<?php echo htmlspecialchars($_POST['author'] ?? $book['author']); ?>" 
                   required>
        </div>

        <div class="form-row">
            <label>Year Published</label>
            <input type="text" name="year_published" 
                   value="<?php echo htmlspecialchars($_POST['year_published'] ?? $book['year_published']); ?>">
        </div>

        <div class="form-row">
            <button type="submit" class="btn">Update</button>
            <a href="index.php" class="btn secondary">Back</a>
        </div>
    </form>
</div>
</body>
</html>
