<?php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            background-color:black;
            text-align: center;
            margin-top: 50px;
            font-family: Arial;
        }
        
        table {
            margin: 0 auto;
            border-collapse: collapse;
            background:cyan;
            border-radius: 15px;
            overflow: hidden;
        }
        
        td {
            padding: 10px;
            text-align: left;
        }
        
        input {
            padding: 5px;
            width: 200px;
        }
        
        button {
            padding: 8px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <h1>Login</h1>
    
    <form method="POST" action="3rd.php">
        <table>
            <tr>
                <td>ID:</td>
                <td><input type="text" name="id" required></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td>Username:</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <button type="submit">Login</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
<?php
?>
