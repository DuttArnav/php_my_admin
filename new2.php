<?php
// PHP Init
include 'oddinrange.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number Input</title>
    <style>
        *{
            box-sizing: border-box;
             display: flex;
            justify-content: center;
            align-items: center;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        
        .container {
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
             display: flex;
            justify-content: center;
            align-items: center;
        }
        
        h1 {
            color: #FF8C00;
            margin-bottom: 30px;
            text-align: center;
             display: flex;
            justify-content: center;
            align-items: center;
        }
        
        table {
            border-collapse: collapse;
             display: flex;
            justify-content: center;
            align-items: center;
        }
        
        th {
            background-color: #FF8C00;
            color: white;
            padding: 12px 20px;
            text-align: left;
             display: flex;
            justify-content: center;
            align-items: center;
        }
        
        td {
            padding: 12px 20px;
            border-bottom: 1px solid #ddd;
             display: flex;
            justify-content: center;
            align-items: center;
        }
        
        input {
            width: 150px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
             display: flex;
            justify-content: center;
            align-items: center;
        }
        
        button {
            margin-top: 20px;
            padding: 10px 30px;
            background-color: #FF8C00;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
             display: flex;
            justify-content: center;
            align-items: center;
        }
        
        button:hover {
            background-color: #e67e00;
             display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Enter Two Numbers</h1>
        
        <form method="POST">
            <table>
                <thead>
                    <tr>
                        <th>Number 1</th>
                        <th>Number 2</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="number" name="NUM1" placeholder="Enter number" required></td>
                        <td><input type="number" name="NUM2" placeholder="Enter number" required></td>
                    </tr>
                </tbody>
            </table>
            
            <button type="submit">Submit</button>
        </form>
    </div>
    
    <?php
   
    ?>
</body>
</html>
