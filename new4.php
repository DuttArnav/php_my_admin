if(isset($_POST['Smallest']) && isset($_POST['Largest'])){
    $smallest_num=$_POST['Smallest'];
    $largest_num=$_POST['Largest'];
    if($smallest_num>$largest_num){
        $temp=$smallest_num;
        $smallest_num=$largest_num;
        $largest_num=$temp;
    }
  if($smallest_num%2==0)=$smallest_num++;
   echo"$smallest_num";
  if($largest_num%2==0)=$largest_num--;
   echo"$largest_num";
   
    