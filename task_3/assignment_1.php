<?php
// المسألة 1
echo "Question 1 :";
echo "<br>";
$age=20;
if($age>=18){
    echo "welcome to the website.";
}
else{
   echo "Sorry,you cannot enter.";
}
echo "<br>";
//المسألة 2

echo "Question 2 :";
echo "<br>";
 function numbers($x,$y){
     $mul=$x*$y;
      $sub=$x-$y;
  $div=$x/$y;
    echo 'multiplication ='. $mul;
    echo '<br>';
     echo 'subtraction =' .$sub;
    echo '<br>';
     echo 'division=' .$div;
    echo '<br>';
}

numbers(10,5);
echo '<br>';

 //مسألة 3

 echo "Question 3:";
echo "<br>";
function sumArr( $arr){
$sum=0;
  for($i=0;$i<count($arr);$i++){
    $sum+=$arr[$i];
  }
  return $sum;
}
$arr=[5,15,25,35,45];
echo "sum of array =".sumArr($arr);

echo '<br>';

//مسألة 4

echo "Question 4 :";
echo "<br>";
$films=array("Fast","Predestination","Persuit","Prestige");
$keyword="Prestige";
$found="NO";
for($i=0;$i<count($films);$i++){
    if($films[$i]==$keyword){
      $found="YES";
      break;
    }
}
echo $found;

echo '<br>';

//المسألة 5

echo "Question 5 :";
echo "<br>";

function RouteBubble($arr_2){
    $n=count($arr_2);
    for($i=0;$i<$n-1;$i++){
        for($j=0;$j<$n-$i-1;$j++){
       if($arr_2[$j]>$arr_2[$j+1]){
        $temp=$arr_2[$j];
        $arr_2[$j]=$arr_2[$j+1];
        $arr_2[$j+1]=$temp;

       }
    }}
    return $arr_2;
    
}
$arr_2=[4,8,3,9,5];
$array_sort=RouteBubble($arr_2);
foreach($array_sort as $result){
    echo $result;
    echo " ";
}

echo '<br>';

//المسألة 6
echo "Question 6 :";
echo "<br>";

$tests=array(5,4,9,3,1,7,5,8,6);
$n=count($tests);
$max_arr=$tests[0];
for($i=0;$i<$n;$i++){
    if($max_arr<$tests[$i]){
    $max_arr=$tests[$i];
    }

}
echo "Max Number=".$max_arr;
echo '<br>';

//المسألة 7
echo "Question 7 :";
echo "<br>";

$film=array("avatar","Prestige","avatar","Prestige");
$keyword="avatar";
$n=count($film);
$count=0;
for($i=0;$i<$n;$i++){
        if($film[$i]==$keyword){
        $count++;
        }
    }
echo "the word was repeated ".$count;
echo 'times';
echo '<br>';

//المسألة  8
   echo "Question 8 :";
echo "<br>";
function RouteRandomPass($length){
$words=array("Rana","Salma","Mariam","Nour","Farida","Lina");
$result=array();
for($i=0;$i<count($words);$i++){
    if(strlen($words[$i])==$length){
        $result[]=$words[$i];
       // return $result;
    }}
   
if (count($result) > 0) {
        $random = rand(0, count($result) - 1);
        return $result[$random];
    }
     else {
        return "The word does not exist";
    }

}
echo "the word : ".RouteRandomPass(4);
echo '<br>';

//المسألة  9
echo "Question 9 :";
echo "<br>";

$test=array(1,"tariq",1.5,true,7,'s',false);
  //         for
for($i=0;$i<count($test);$i++){
    if(is_bool($test[$i])){
        if($test[$i]==true){
            echo "Yes";
            echo ' , ';
        }
        elseif($test[$i]==false){
            echo "No";
            echo '  ';
        }
    }
    else{
        echo $test[$i];
        echo ' , ';
    }
}
echo '<br>';
 //          while
 $i=0;
 while($i<count($test)){
if(is_bool($test[$i])){
        if($test[$i]==true){
            echo "Yes";
            echo ' , ';
        }
        elseif($test[$i]==false){
            echo "No";
            echo '  ';
        }
    }
    else{
        echo $test[$i];
        echo ' , ';
    }
    $i++;
 }

echo "<br>";

/////////المسألة 11///////////////

echo "Question 11 :";
echo "<br>";

$arr_one=['a','b','c','d'];
$arr_two=['c','d','e','f'];
    for($i=0;$i<count($arr_one);$i++){
        for($j=0;$j<count($arr_two);$j++){
       if($arr_one[$i]==$arr_two[$j]){
        echo $arr_one[$i];
        echo " - ";
       }
    }
   }
   echo "<br>";

   //المسألة  10

   echo "Question 10 :";
echo "<br>";

$nums=array(6,4,9,3,12,8,7);

sort($nums);
for($i=0;$i<count($nums);$i++){
echo $nums[$i];
echo " ";}
echo '<br>';

//////// المسألة 12//////////////////
echo "Question 12 :";
echo "<br>";

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

   $price = $_POST["price"];
    $quantity = $_POST["quantity"];
    $errors=[];

    if (!is_numeric($price) || !is_numeric($quantity)) {

       $errors[]="Error: You must enter numbers only.";

    } 
    elseif ($price < 0 || $quantity < 0) {

        $errors[]="Negative numbers are not allowed.";

    } 
    if (count($errors) > 0) {
    $_SESSION['errors'] = $errors;
    header("Location:last_exercise.php");
    exit;}

    else {

        $total = $price * $quantity;

        if ($total < 1000) {
            $discount = $total * 0.10;
        } else {
            $discount = $total * 0.15;
        }

        $finalPrice = $total - $discount;

        echo "Total Price Before Discount: " . $total ;
        echo '<br>';
        echo "Discount: " . $discount ;
        echo "<br>";
        echo "Total price after discount: " . $finalPrice;
    }

}






?>