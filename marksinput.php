<?php
if(isset($_POST['name']) && isset($_POST['eng']) && isset($_POST['maths']) && isset($_POST['phy']) && isset($_POST['chem'])){
    $name=$_POST['name'];
    $eng=$_POST['eng'];
    $maths=$_POST['maths'];
    $phy=$_POST['phy'];
    $chem=$_POST['chem'];
    if($name==null || $eng==null || $maths==null || $phy==null || $chem==null){
        echo"Please enter all the details";
    }

    $total=$eng+$maths+$phy+$chem;
    $average=$total/4;

    echo"Name: $name <br>";
    echo"Total Marks: $total <br>";
    echo"Average Marks: $average <br>";

    $average10=$average/10;
    if($average10>=9){
        echo"Grade: A+";
    }
    else if($average10>=8){
        echo"Grade: A";
    }
    else if($average10>=7){
        echo"Grade: B+";
    }
    else if($average10>=6){
        echo"Grade: B";
    }
    else if($average10>=5){
        echo"Grade: C+";
    }
    else if($average10>=4){
        echo"Grade: C";
    }
    else{
        echo"Grade: F";

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marks Input</title>
</head>
<body>
    <>

</body>
</html>
?>