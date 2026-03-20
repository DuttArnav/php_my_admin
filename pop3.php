<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body {
            background-color: grey;
        }

        table {
            width: fit-content;
            padding: 1.5rem;
            border-radius: 1rem;
        }

        tbody {
            background-color: cyan;
        }

        h2 {
            width: fit-content;
            padding: 1rem;
            background-color: black;
            color: white;
        }
    </style>
</head>

<body>

<table>
<tbody>
<form method="post">
    <tr>
        <td><label>Student Name:</label></td>
        <td><input type="text" name="sname"></td>
    </tr>

    <tr>
        <td><label>English:</label></td>
        <td><input type="number" name="eng"></td>
    </tr>

    <tr>
        <td><label>Math:</label></td>
        <td><input type="number" name="math"></td>
    </tr>

    <tr>
        <td><label>Physics:</label></td>
        <td><input type="number" name="phy"></td>
    </tr>

    <tr>
        <td><label>Chemistry:</label></td>
        <td><input type="number" name="chem"></td>
    </tr>

    <tr>
        <td colspan="2" style="text-align: center;">
            <button type="submit" name="submit">Submit</button>
        </td>
    </tr>
</form>
</tbody>
</table>

</body>
</html>

<?php
if (isset($_POST['submit'])) {

    $name = $_POST['sname'];
    $eng  = $_POST['eng'];
    $math = $_POST['math'];
    $phy  = $_POST['phy'];
    $chem = $_POST['chem'];

    if ($name != "" && $eng != "" && $math != "" && $phy != "" && $chem != "") {

        $total = $eng + $math + $phy + $chem;
        $percentage = ($total / 400) * 100;

        echo "<h3>Total: $total</h3>";
        echo "<h3>Percentage: " . number_format($percentage, 2) . "%</h3>";

        if ($percentage >= 90) {
            echo "<h3>Grade: A+</h3>";
        }
        else if ($percentage >= 75) {
            echo "<h3>Grade: A</h3>";
        }
        else if ($percentage >= 60) {
            echo "<h3>Grade: B</h3>";
        }
        else if ($percentage >= 50) {
            echo "<h3>Grade: C</h3>";
        }
        else {
            echo "<h3>Grade: F</h3>";
        }

    } else {
        echo "<h3>All details are required!</h3>";
    }
}
?>
