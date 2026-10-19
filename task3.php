<?php

// question 10
$number = 45;
if($number > 0){
    echo "the number is positive <br>";
}
elseif($number === 0){
    echo "the number is zero <br>";
}
else{
    echo "the number is negative <br>";
}


// question 11
echo $number%2 === 0 ? "The number is even":"The number is odd <br>";

// question 12
$total = 7;
  if($total >= 70 && $total<= 100){
            $grade = "A";
        }
        elseif($total <= 69 && $total >= 60){
            $grade = "B";
        }
         elseif($total <= 59 && $total >= 50){
            $grade = "C";
        }
         elseif($total <= 49 && $total >= 45){
            $grade = "D";
        }
         elseif($total <= 44 && $total >= 40){
            $grade = "E";
        }
        elseif($total < 39 && $total > 0){
            $grade ="F";
        }
        else{
            $grade = "invalid score";
        }
echo $grade ."<br>";


// question 13

$age = 19;
$hasvoterscard = false;
if($age >= 18 && $hasvoterscard == true){
    echo "You're 18+ and you have voters card , therefore you can vote <br>";
}
elseif($age >= 18 && $hasvoterscard == false){
    echo "You're below 18 and you don't have voters card , therefore you can't vote <br>";
}
elseif($age < 18){
    echo "You're under 18 and can't vote <br>";

}
else {
    echo "Underage <br>";
}

// question 14

// done in number 11
?>