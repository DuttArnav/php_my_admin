<?php
$array_1=array("arnav","","aditya","arnav","Rohit","siya");
$array_2=array_filter($array_1);
function unique(...$username){
    return $username;
}
unique($array_1);
if(isset($_POST['submit'])) {
    $array_1=$_POST['array_1'];
    if($array_1!="")
        {
            $array_2=unique($array_1);
            if($array_1!=$array_2)
                {
                    echo "Duplicate username in system";
                }
        }
}