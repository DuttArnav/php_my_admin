<?php
$start=$_POST['NUM1'];
$end=$_POST['NUM2'];
if($start>$end){
    $start=$start+$end;
    $end=$start-$end;
    $start=$start-$end;
}
if($start%2==0){
    $start=$start+1;
}
for($i=$start;$i<=$end;$i=$i+2){
    echo $i."odd number <br>";
}