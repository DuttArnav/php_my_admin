<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="..\style\main.css">
</head>

<body>
    <form action="#" method="post">
        <table>
            <tbody>
                <tr>
                    <td><label for="name">Name:</label></td>
                    <td><input type="text" name="name" id="name"></td>
                </tr>
                <tr>
                    <td><label for="bloodgroup">Blood Group:</label></td>
                    <td><input type="text" name="bloodgroup" id="bloodgroup"></td>
                </tr>
                <tr>
                    <td><label for="section">Section:</label></td>
                    <td><input type="text" name="section" id="section"></td>
                </tr>
                <tr>
                    <td><label for="contact">Contact:</label></td>
                    <td><input type="text" name="contact" id="contact"></td>
                </tr>
                <tr>
                    <td><label for="gender">Gender:</label></td>
                    <td>Male: <input type="radio" name="gender" id="Male" value="Male">
                        Female: <input type="radio" name="gender" id="Female" value="Female"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="Insert" name="insert">
                        <input type="reset" value="Reset">
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <?php
                        if (isset($_POST['insert'])) {
                            include('connection.php');
                            $name = $_POST['name'];
                            $bloodgroup = $_POST['bloodgroup'];
                            $section = $_POST['section'];
                            $contact = $_POST['contact'];
                            $gender = $_POST['gender'];

                            $query = "INSERT INTO students (name, bloodgroup, section, contact, gender)
          VALUES ('$name','$bloodgroup','$section','$contact','$gender')";

                            $result = mysqli_query($con, $query);

                            if ($result) {
                                echo "Student Record Inserted";
                            } else {
                                echo "Record not inserted.<br>";
                                echo "Error Code: " . mysqli_errno($con) . "<br>";
                                echo "Error Message: " . mysqli_error($con);
                            }
                        }
                        ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
</body>

</html>