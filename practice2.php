<!DOCTYPE html>
<html>
<head>
    <title>Academic Evaluation System</title>

    <style>
        body {
            background-color: grey; 
            justify-content: center;


        }
        
        table{
           
            display: flex;
            align-items: center;
            flex-direction: column;

            padding: 1.5rem;
            border-radius: 1rem;/

            margin: 0 auto;
}
        
        tbody{
            background-color: cyan;
        }

        h2{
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
                    <td><label>Roll Number:</label></td>
                    <td><input type="number" name="roll"></td>
                </tr>

                <tr>
                    <td><label>Subject1:</label></td>
                    <td><input type="number" name="Subject1"></td>
                </tr>

                <tr>
                    <td><label>Subject2:</label></td>
                    <td><input type="number" name="Subject2"></td>
                </tr>

                <tr>
                    <td><label>Subject3:</label></td>
                    <td><input type="number" name="Subject3"></td>
                </tr>
                <tr>
                    <td><label>Subject4:</label></td>
                    <td><input type="number" name="Subject4"></td>
                </tr>
                <tr>
                    <td><label>Subject5:</label></td>
                    <td><input type="number" name="Subject5"></td>
                </tr>

                <tr>
                    <td colspan="2" style="text-align: center;">
                        <button type="Submit" name="Submit">Submit</button>
                    </td>
                </tr>
            </form>
    </table>
    <style>
        button {
            background: black;
            color: white;
        }
        </style>
    <?php
if (isset($_POST['Submit']))
    { #very important to verify the variable name because usme cahl nhi rhi thi.
$Student_Name = $_POST['sname'];
$Roll_Number=$_POST['roll'];
     $Subject1 = $_POST['Subject1'];
  $Subject2 = $_POST['Subject2'];
   $subject3 = $_POST['Subject3'];
    $Subject4  = $_POST['Subject4'];
    $Subject5 = $_POST['Subject5'];
       # $percenntage2=($eng*100)/100;
          # $percentage3=($math*100)/100;
            #$Percentage4=($phys*100)/100;
             #$percentage5=($chem*100)/100;

    if ($Student_Name != ""&& $Roll_Number !=""&& $Subject1 !="" && $Subject2 !="" && $subject3 != "" && $Subject4 != "" && $Subject5 != "" ) {
       
        # $total =$Subject1+ $eng + $math + $phys + $chem; #Logic not acorrect

        $total = $Subject1 + $Subject2 + $subject3 + $Subject4 + $Subject5;
        $percentage = ($total / 400) * 100; #perecntaage takage;
        if ($percentage >= 90) 
        {
            echo "Grade: A+";
        }
        else if ($percentage >= 75)
        {
            echo "Grade: A  ";
        }
        else if ($percentage >= 60) {
            echo "Grade: B";
        }
        else if ($percentage >= 50) {
            echo "Grade: C";
        }
        else {
            echo "Grade: F";
        }

    } else {
        echo "All details are required!";
    }
}
?>