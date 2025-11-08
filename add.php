<?php
require_once __DIR__ . '/config.php';
$conn = db_connect();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $year_published = trim($_POST['year_published'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');

    if ($title === '') { $errors[] = 'Title is required.'; }
    if ($author === '') { $errors[] = 'Author is required.'; }

    if (empty($errors)) {
        // normalize year: use NULL when empty, otherwise cast to int for the integer column
        $year = ($year_published === '') ? null : (int)$year_published;

        $query = "INSERT INTO `books` (`title`, `author`, `year_published`) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        // check prepare() success before binding
        if (!$stmt) {
            $errors[] = 'Database prepare failed: ' . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($stmt,"ssi",$title, $author, $year_published);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header('Location: index.php?msg=' . urlencode('Book added successfully.'));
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
    <title>Add Book - Library Book Tracker</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Add New Book</h1>
    <?php if (!empty($errors)): ?>
        <div class="notice error">
            <ul>
                <?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-row">
            <label>Title *</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
        </div>
        <div class="form-row">
            <label>Author *</label>
            <input type="text" name="author" value="<?php echo htmlspecialchars($_POST['author'] ?? ''); ?>">
        </div>
        <div class="form-row">
            <label>Year published</label>
            <input type="number" name="year_published" value="<?php echo htmlspecialchars($_POST['year_published'] ?? ''); ?>">
        </div>
        <!-- <div class="form-row">
            <label>Year</label>
            <input type="number" name="year" value="<?php echo htmlspecialchars($_POST['year'] ?? ''); ?>">
        </div> -->
        <!-- <div class="form-row">
            <label>ISBN</label>
            <input type="text" name="isbn" value="<?php echo htmlspecialchars($_POST['isbn'] ?? ''); ?>">
        </div> -->
        <div class="form-row">
            <button type="submit" class="btn">Save</button>
            <a href="index.php" class="btn secondary">Back</a>
        </div>
    </form>
</div>
</body>
</html>
