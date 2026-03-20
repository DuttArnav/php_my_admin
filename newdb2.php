<!DOCTYPE html>
<html lang="en">
include('connection.php');
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>
    <link rel="stylesheet" href="..\style\main.css">
</head>

<body>
    <form action="#" method="post">
        <table>
            <tbody>
                <tr>
                    <td><label for="section">Section:</label></td>
                    <td><input type="text" name="section" id="section"></td>
                </tr>
</head>

<body>
    <form action="#" method="post">
        <table>
            <tbody>
                <tr>
                    <td><label for="section">Section:</label></td>
                    <td><input type="text" name="section" id="section"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center"><input type="submit" value="Submit" name="submit"><input type="reset" value="Reset"></td>
                </tr>
            </tbody>
        </table>
    </form>
    <br>
    <?php
    if (isset($_POST['submit'])) {
        $section = $_POST['section'];
        include('connection.php');
        $query = "SELECT * FROM students WHERE section='$section'";
        $result = @mysqli_query($con, $query);
        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                echo "<table border='1'>
                                <tr><th colspan='5'>Search Results for: $section</th></tr>
                                <tr><th>Name</th><th>Blood Group</th><th>Section</th><th>Contact</th><th>Gender</th></tr>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr><td>" . $row['name'] . "</td><td>" . $row['bloodgroup'] . "</td><td>" . $row['section'] . "</td><td>" . $row['contact'] . "</td><td>" . $row['gender'] . "</td></tr>";
                }
                echo "</table>";
            } else {
                echo "No records found for the section: $section";
            }
        } else {
            echo "Error executing query.<br>";
            echo "Error Code: " . mysqli_errno($con) . "<br>";
            echo "Error Message: " . mysqli_error($con);
        }
    }
    ?>
</body>

</html>