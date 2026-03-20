<?php
mysqli_report(MYSQLI_REPORT_OFF);

// Connect to MySQL as root, without specifying the database yet
$con = @mysqli_connect("localhost", "root", "")
 or die("<p>Could not connect to MySQL server: " . mysqli_connect_error() . "</p>"); 

// Ensure the database exists
$db_query = "CREATE DATABASE IF NOT EXISTS student_database";
if (!mysqli_query($con, $db_query)) {
    die("<p>Error creating database: " . mysqli_error($con) . "</p>");
}

// Select the student_database
if (!mysqli_select_db($con, "student_database")) {
    die("<p>Could not select the database: " . mysqli_error($con) . "</p>");
}
?>