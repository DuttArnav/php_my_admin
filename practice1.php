<DOCTYPE! html>
<lang="en">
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
            transform: rotate(-6deg);
            border: 2px red;
            border-radius:50px 20px
            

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
    <h1>Welcome to PHP</h1>
    <table>
        <tbody>
            <form action="#" method="post">
            <tr>
                <td>Name:</td>
                <td><input type="text" name="name"></td>
            </tr>
            <tr>
                <td>Age:</td>
                <td><input type="number" name="age"></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email"></td>
            </tr>
            <tr>    <td>Password:</td>
                <td><input type="password" name="password"></td>
            </tr>   
            <td colspan="2" style="text-align: center;">
                <button type="submit" name="submit">Submit</button>
            </td> 
            </form>
    </table>   
</body>
<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    echo "<h3>Form Data:</h3>";
    echo "Name: $name <br>";
    echo "Age: $age <br>";
    echo "Email: $email <br>";

    $correct_email = "admin@gmail.com";
    $correct_password = "12345";

    if($email == $correct_email && $password == $correct_password)
    {
        echo "<br><b>Login Successful!</b>";
    }
    else
    {
        echo "<br><b>Invalid Email or Password!</b>";
    }
}
?>


