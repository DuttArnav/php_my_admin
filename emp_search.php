<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style/main.css">
</head>
<body>
    <form action="#" method="post">
        <table>
            <tbody>
                <tr>
                    <td><label for="eid">Employee ID:</label></td>
                    <td><input type="text" id="eid" name="eid"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="Search" name="search">
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" align="center">
                        <?php
                        if (isset($_POST['search'])) {
                            echo "<p>Searching Employee Records...</p>";
                            include('database2.php');
                            $eid = $_POST['eid'];
                            $sql = "SELECT * FROM emp WHERE eid='$eid'";
                            $result = mysqli_query($con, $sql);
                            if (mysqli_num_rows($result) > 0) {
                                echo "<p>Found Following Employee Record/s...</p>";
                                echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Department</th><th>Salary</th></tr>";
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr><td>" . $row['eid'] . "</td><td>" . $row['Name'] . "</td><td>" . $row['dept'] . "</td><td>" . $row['Salary'] . "</td></tr>";
                                }
                                echo "</table>";
                            } else {
                                echo "<p>No employee records found for ID: " . htmlspecialchars($eid) . "</p>";
                            }
                            mysqli_close($con);
                        }
                        ?>

                    </td>
                </tr>
            </tfoot>
        </table>
    </form>
</body>
</html>