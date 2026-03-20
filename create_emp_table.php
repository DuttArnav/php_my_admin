<?php
mysqli_report(MYSQLI_REPORT_OFF);

$con = @mysqli_connect("localhost", "root", "", "student_database")
 or die("<p>Could not connect to the database: " . mysqli_connect_error() . 
 " Error code: " . mysqli_connect_errno() . "</p>");

// Check if connection is successful
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create the emp table
$createTableQuery = "CREATE TABLE IF NOT EXISTS emp (
    eid INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    dept VARCHAR(50) NOT NULL,
    Salary DECIMAL(10, 2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($con, $createTableQuery)) {
    echo "<h2 style='color: green;'>✓ Employee table created successfully!</h2>";
    echo "<p>The 'emp' table is now ready to store employee data.</p>";
    echo "<p><a href='newdb1.php'>Go to Employee Form</a></p>";
} else {
    echo "<h2 style='color: red;'>✗ Error creating table:</h2>";
    echo "<p>" . mysqli_error($con) . "</p>";
}

mysqli_close($con);
?>
