<?php
include 'kuchtoh.php';
greeting();
echo "<br>";
$resultsum1 = add(10, 20);
echo "Sum of 10 and 20 is: " . $resultsum1;
echo "<br>";
$resultsub1 = subtract(50, 15);
echo "Subtraction of 15 from 50 is: " . $resultsub1;
echo "<br>";

$resultdiv1 = divide(100, 4);
echo "Division of 100 by 4 is: " . $resultdiv1;
echo "<br>";
$function multiply($a, $b) {
    $result = $a . $b;
    return $result;
}
multiply(5, 6);
echo "Multiplication of 5 and 6 is: " . multiply(5, 6);
echo "<br>";

echo "this is before making making changes that require include call br"

$a=<input type="text">
for($i=0;$i<$a;$i++){
    if($i%2!=0){
        array=[$i];
        for($j=0;$j<sizeof(array);$j++){
            if(array[$j]>array[$j+1]){
              temp=array[$j];
              array[$j]=array[$j+1];
                array[$j+1]=temp;
                }
            }
        echo array[$j];
        for($j=0;$j<sizeof(array);$j++){
            if(array[$j]<array[$j+1]){
              temp=array[$j];
              array[$j]=array[$j+1];
                array[$j+1]=temp;
                }
            } 
         echo array[$j];       
    }
}
ob_implicit_flush(true);
ob_end_flush();

$numbers= range(1,10);

foreach ($numbers as $number)
    {
        echo $number ."<br>";
        flush();
        sleep(1);
    }
?>
