<?php
require_once __DIR__ . '/config.php';
$conn = db_connect();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php?msg=' . urlencode('Invalid book ID.'));
    exit;
}

// prepare DELETE and check
$query = "DELETE FROM `books` WHERE `id` = ?";
$stmt = mysqli_prepare($conn, $query);
if (!$stmt) {
    mysqli_close($conn);
    header('Location: index.php?msg=' . urlencode('Database error: ' . mysqli_error($conn)));
    exit;
}
mysqli_stmt_bind_param($stmt, 'i', $id);
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header('Location: index.php?msg=' . urlencode('Book deleted successfully.'));
    exit;
} else {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header('Location: index.php?msg=' . urlencode('Delete failed: ' . $err));
    exit;
}
?>
