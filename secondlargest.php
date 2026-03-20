<?php
$numbers=array(10,23,56,78,89,90,34,22);
if($numbers[0]>$numbers[1]){
    $largest=$numbers[1];
    $secondlargest=$numbers[0];
}
else{
    $largest=$numbers[0];
    $secondlargest=$numbers[1];
}
$count=sizeof($numbers);
for($i=2;$i<count;$i++){
   if($numbers[$i]>$largest){
        $secondlargest=$largest;
        $largest=$numbers[$i];
    }
    else if($numbers[$i] > $secondlargest && $numbers[$i] != $largest){
        $secondlargest=$numbers[$i];
    }
}  

