<?php
// PHP Logic
$result = "";

if (isset($_POST['NUM1']) && isset($_POST['NUM2'])) {
    $num1 = $_POST['NUM1'];
    $num2 = $_POST['NUM2'];

    if ($num1 > $num2) {
        $temp = $num1;
        $num1 = $num2;
        $num2 = $temp;
    }

    $odds = [];

    for ($i = $num1; $i <= $num2; $i++) {
        if ($i % 2 != 0) {
            $odds[] = $i;
        }
    }

    if (count($odds) > 0) {
        $result = "Odd numbers between $num1 and $num2: " . implode(", ", $odds);
    } else {
        $result = "No odd numbers found between $num1 and $num2.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Odd Numbers in Range</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 420px;
        }

        h1 {
            color: #FF8C00;
            margin-bottom: 25px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #FF8C00;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        button {
            margin-top: 20px;
            padding: 10px;
            width: 100%;
            background-color: #FF8C00;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background-color: #e67e00;
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #fff3e0;
            border-left: 5px solid #FF8C00;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Enter Two Numbers</h1>

    <form method="POST">
        <table>
            <tr>
                <th>Number 1</th>
                <th>Number 2</th>
            </tr>
            <tr>
                <td><input type="number" name="NUM1" required></td>
                <td><input type="number" name="NUM2" required></td>
            </tr>
        </table>

        <button type="submit">Submit</button>
    </form>

   
</div>


</body>
</html>
