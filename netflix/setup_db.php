<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = 'localhost'; $user = 'root'; $pass = '';

$con = @mysqli_connect($host, $user, $pass);
if (!$con) die('<p style="color:red">Cannot connect to MySQL: ' . mysqli_connect_error() . '</p>');

$steps = [];

// 1. Create database
if (mysqli_query($con, "CREATE DATABASE IF NOT EXISTS netflix_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    $steps[] = ['ok', 'Created database <b>netflix_db</b>'];
} else {
    $steps[] = ['err', 'Failed to create database: ' . mysqli_error($con)];
}

mysqli_select_db($con, 'netflix_db');

// 2. Users table - with email and password for login
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar_color VARCHAR(20) NOT NULL,
    avatar_letter CHAR(1) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if (mysqli_query($con, $sql)) $steps[] = ['ok', 'Created table <b>users</b> (with email + password)'];
else $steps[] = ['err', 'users table: ' . mysqli_error($con)];

// Add email/password columns if table already existed without them
$alter_queries = [
    "ALTER TABLE users ADD COLUMN email VARCHAR(100) NOT NULL DEFAULT '' AFTER name",
    "ALTER TABLE users ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '' AFTER email",
];
foreach ($alter_queries as $q) {
    @mysqli_query($con, $q); // silently skip if column already exists
}

// 3. Watch history table
$sql = "CREATE TABLE IF NOT EXISTS watch_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    imdb_id VARCHAR(20) NOT NULL,
    title VARCHAR(255) NOT NULL,
    poster TEXT,
    genre VARCHAR(150),
    mood VARCHAR(30),
    imdb_rating VARCHAR(10),
    year VARCHAR(10),
    watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_watch (user_id, imdb_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if (mysqli_query($con, $sql)) $steps[] = ['ok', 'Created table <b>watch_history</b>'];
else $steps[] = ['err', 'watch_history table: ' . mysqli_error($con)];

// 4. Mood sessions table
$sql = "CREATE TABLE IF NOT EXISTS mood_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    mood VARCHAR(30) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
if (mysqli_query($con, $sql)) $steps[] = ['ok', 'Created table <b>mood_sessions</b>'];
else $steps[] = ['err', 'mood_sessions table: ' . mysqli_error($con)];

// 5. Seed 5 users with email and password
$users = [
    ['Alice', 'alice@netflix.com', 'alice123',  '#E50914', 'A'],
    ['Bob',   'bob@netflix.com',   'bob123',    '#0080FF', 'B'],
    ['Carol', 'carol@netflix.com', 'carol123',  '#00C873', 'C'],
    ['Dave',  'dave@netflix.com',  'dave123',   '#FF8C00', 'D'],
    ['Eve',   'eve@netflix.com',   'eve123',    '#9B59B6', 'E'],
];
$inserted = 0; $skipped = 0;
foreach ($users as $u) {
    $name   = mysqli_real_escape_string($con, $u[0]);
    $email  = mysqli_real_escape_string($con, $u[1]);
    $pass_h = password_hash($u[2], PASSWORD_DEFAULT);
    $pass_e = mysqli_real_escape_string($con, $pass_h);
    $color  = mysqli_real_escape_string($con, $u[3]);
    $letter = mysqli_real_escape_string($con, $u[4]);
    $r = mysqli_query($con, "INSERT IGNORE INTO users (name, email, password, avatar_color, avatar_letter)
                             VALUES ('$name', '$email', '$pass_e', '$color', '$letter')");
    if ($r && mysqli_affected_rows($con) > 0) $inserted++;
    else $skipped++;
}
$steps[] = ['ok', "Seeded 5 users: <b>$inserted inserted</b>, $skipped already existed"];

mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Netflix DB Setup</title>
<style>
  body { background: #f0f0f0; font-family: Arial, sans-serif; padding: 20px; }
  h1 { color: #cc0000; }
  .card { background: #fff; border: 1px solid #ccc; padding: 20px; max-width: 500px; }
  .step { margin: 8px 0; font-size: 15px; }
  .ok { color: green; }
  .err { color: red; }
  a.go { display: inline-block; margin-top: 20px; background: #cc0000; color: #fff;
         text-decoration: none; padding: 10px 20px; font-weight: bold; }
  a.go:hover { background: #990000; }
  table { border-collapse: collapse; margin-top: 20px; width: 100%; }
  th, td { border: 1px solid #999; padding: 6px 10px; font-size: 13px; text-align: left; }
  th { background: #ddd; }
</style>
</head>
<body>
<div class="card">
  <h1>Netflix DB Setup</h1>

  <?php foreach ($steps as $s): ?>
    <div class="step <?= $s[0] ?>">
      <?= $s[0] === 'ok' ? '&#10003;' : '&#10007;' ?> <?= $s[1] ?>
    </div>
  <?php endforeach; ?>

  <br>
  <b>5 User Login Credentials (for teacher demo):</b>
  <table>
    <tr><th>Name</th><th>Email</th><th>Password</th></tr>
    <tr><td>Alice</td><td>alice@netflix.com</td><td>alice123</td></tr>
    <tr><td>Bob</td>  <td>bob@netflix.com</td>  <td>bob123</td></tr>
    <tr><td>Carol</td><td>carol@netflix.com</td><td>carol123</td></tr>
    <tr><td>Dave</td> <td>dave@netflix.com</td> <td>dave123</td></tr>
    <tr><td>Eve</td>  <td>eve@netflix.com</td>  <td>eve123</td></tr>
  </table>

  <a class="go" href="index.php">Go to App</a>
</div>
</body>
</html>
