<?php

// question 15
$day_number = 5;
switch ($day_number){
    case 1:
        echo "Sunday <br>";
         break;
    case 2:
        echo "Monday <br>";
         break;
    case 3:
        echo "Tuesday <br>";
         break;
    case 4:
        echo "Wednesday <br>";
         break;
    case 5:
        echo "Thursday <br>";
         break;
     case 6:
        echo "Friday <br>";
        break;
     case 7:
        echo "Saturday <br>";
        break;
    default:
    echo "invalid day <br>";
};

// qustion 16
$num1 = 6;
$num2 = 0;
$operator = "";
switch ($operator){
    case "+":
        echo $num1 + $num2 ."<br>";
        break;
     case "-":
        echo $num1 - $num2 ."<br>";
        break;
    case "*":
        echo $num1 * $num2 ."<br>";
        break;    
    case "/":
        if($num2 === 0){
            echo "impossible to divide a number with 0" ."<br>";
        } 
        else{
            echo $num1 / $num2 ."<br>";
        }   
    default:
    echo "invalid operator";
    
}
// question 17

$month_name = "April";
switch($month_name){
    case "September":
    case "April":
    case "June":
    case "November":
        echo  $month_name ." has 30 days <br>";
        break;
    case "January":
    case "March":
    case "May":
    case "July":
    case "August":
    case "Octomber":
    case "November":
    case "December":
        echo  $month_name ." has 31 days <br>";
        break;
    case "February":
        echo $month_name ." has 28days in a year and 29days in leap year <br>";
        break;
    default:
    echo "invalid month <br>";
    break;
}
?>