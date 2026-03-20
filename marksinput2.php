<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-color: blanchedalmond;
        }

        table {
            width: fit-content;
            padding: 1.5rem;
            margin-inline: auto;
            border: .25rem inset purple;
            border-radius: 1rem;
            background-color: orange;
            margin-top: 2rem;
            transform: rotate(6deg);
            

        }

        tbody {
            transform: rotate(6deg);
            background-color: cyan;
        }

        h2 {
            width: fit-content;
            padding: 1rem;
            margin-inline: auto;
            border: .25rem solid black;
            border-radius: 1rem;
            background-color: black;
            color: white;
        }
    </style>
</head>

<body>
    <table>
        <tbody>
            <form action="#" method="post">
                <tr>
                    <td><label for="sname">Name:</label></td>
                    <td><input type="text" name="sname" id="sname"></td>
                </tr>
                <tr>
                    <td><label for="eng">English:</label></td>
                    <td><input type="number" name="eng" id="eng"></td>
                </tr>
                <tr>
                    <td><label for="math">Math:</label></td>
                    <td><input type="number" name="math" id="math"></td>
                </tr>
                <tr>
                    <td><label for="phy">Physics:</label></td>
                    <td><input type="number" name="phy" id="phy"></td>
                </tr>
                <tr>
                    <td><label for="chem">Chemistry:</label></td>
                    <td><input type="number" name="chem" id="chem"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center"><input type="submit" name="submit" value="Submit"> <input type="reset" value="Reset"></td>
                </tr>
            </form>
        </tbody>
    </table>
</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['sname'];
    $eng = $_POST['eng'];
    $math = $_POST['math'];
    $phy = $_POST['phy'];
    $chem = $_POST['chem'];

    if ($name != null && $eng != null && $math != null && $phy != null && $chem != null) {
        $total = $eng + $math + $phy + $chem;
        $average = $total / 4;
        echo "<h2>Total Score: $total </h2>";
        echo "<h2>Average Score: $average </h2>";
        // Determine grade using switch-case
        $average10 = (int)($average / 10);
        switch ($average10) {
            case 9:
                echo "<h2>$name you got grade: A</h2>";
                break;
            case 8:
                echo "<h2>$name you got grade: B</h2>";
                break;
            case 7:
                echo "<h2>$name you got grade: C</h2>  ";
                break;
            case 6:
            case 5:
                echo "<h2>$name you got grade: D</h2>";
                break;
            default:
                echo "<h2>$name you got grade: F</h2>";
                break;
        }
    } else {
        echo "<h2>Kindly enter the data in all the fields and try again!!</h2>";
    }
}
?>