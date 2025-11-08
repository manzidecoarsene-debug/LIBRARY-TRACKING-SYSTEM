<?php
// config.php - database connection
// Update DB_USER and DB_PASS if needed

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');

function db_connect() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn) {
        die('Database connection error: ' . mysqli_connect_error());
    }
    // set charset
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}
?>
