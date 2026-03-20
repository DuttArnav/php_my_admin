<?php
mysqli_report(MYSQLI_REPORT_OFF);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'netflix_db');
define('OMDB_API_KEY', '82b404c'); // Your OMDB API key

function getDB() {
    $con = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$con) {
        http_response_code(500);
        die(json_encode(['error' => 'Database connection failed: ' . mysqli_connect_error()]));
    }
    mysqli_set_charset($con, 'utf8mb4');
    return $con;
}
?>
