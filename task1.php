<?php

// question 1
$string = "String";
$int = 67;
$float = 90.56;
$boolean = true;
$array = ["mango","boy","girl"];
$null = "";
echo var_dump($string) ."<br>";
echo var_dump($int) ."<br>";
echo var_dump($float) ."<br>";
echo var_dump($boolean) ."<br>";
echo var_dump($array) ."<br>";
echo var_dump($null) ."<br>";

// question 2

$a = "25";
$b = 25;
echo var_dump($a == $b) ."<br>";
echo var_dump($a === $b) ."<br>";

// the result differs because the "==" check for value which will make it true because they are both "25" ,
//  while  "===" check for both value and datatype this make it false because they have different datatype

// question 3
$price = "450.75";
$price = (float)$price;
$price += 500; 
echo var_dump($price) ."<br>";

// question 4 

$value = 0;
if(is_int($value)){
    echo $value ." is an integer <br>";
}
elseif(is_string($value)){
    echo $value ." is a string <br>";
}
elseif(is_float($value)){
    echo $value ." is a float <br>";
}
elseif(is_array($value)){
    echo $value ." is an array <br>";
}
elseif(is_bool($value)){
    echo $value ." is a boolean <br>";
}
else{
    echo $value ." is an empty set <br>";
}

?>