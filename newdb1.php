<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Display</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            justify-content: center;
            align-items: center;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #d4692b;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #d4692b;
            color: white;
        }
        button {
            padding: 10px 20px;
            background-color: #1ac38d;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>Employee Data</h1>
    <form method="POST">
    <table>
        <tbody>
              <tr>
                 <td><label for="eid">eid:</label></td>
                 <td><input type="text" name="eid"></td>
              </tr>
              <tr>
                 <td><label for="Name">Name:</label></td>
                 <td><input type="text" name="Name"></td>
              </tr>
              <tr>
                 <td><label for="dept">dept:</label></td>
                 <td><input type="text" name="dept"></td>
              </tr>
              <tr>
                 <td><label for="Salary">Salary:</label></td>
                 <td><input type="text" name="Salary"></td>
              </tr>
              <tr>
              <td colspan="2" style="text-align: center;">
              <button type="submit" name="submit">Submit</button>
              </td>            
              </tr>
        </tbody>
    </table>
    </form>
</body>
</html>
<?php
if(isset($_POST['submit'])){
    echo "Inserting Record into Database...<br>";
    include('database2.php');
    
    // Check if connection is successful
    if (!$con) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    

    
    $eid = mysqli_real_escape_string($con, $_POST['eid']);
    $Name = mysqli_real_escape_string($con, $_POST['Name']);
    $dept = mysqli_real_escape_string($con, $_POST['dept']);
    $Salary = mysqli_real_escape_string($con, $_POST['Salary']);

    if (empty($eid)) {
        $query = "INSERT INTO emp (Name, dept, Salary) VALUES ('$Name', '$dept', '$Salary')";
    } else {
        $query = "INSERT INTO emp (eid, Name, dept, Salary) VALUES ('$eid', '$Name', '$dept', '$Salary')";
    }
    
    if(mysqli_query($con, $query)){
        echo "Employee Record inserted successfully!<br>";
        echo "Data inserted successfully.";
    } else {
        echo "Error inserting data: " . mysqli_error($con);
    }
    
    mysqli_close($con);
}