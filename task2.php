<?php
// question 5
$fruit = array("Mango","Apple","Banana","Pineapple","Water-melon","Pawpaw");
echo $fruit[2] ."<br>";
echo count($fruit)  ."<br>";
echo print_r($fruit)  ."<br>";


// question 6

$student = ["name"=>"Bolaji","age"=> 13,"class" => "jss2","score"=>56];
echo $student["name"] ." is " .$student["age"] ." years old, in  " .$student["class"] ." and scored " .$student["score"]  ."<br>";


// question 7
$students = array(
    array("Bolaji" => 98),
    array("David"=>66),
    array("Khalid"=>45)
);
foreach($students[1] as $key=>$value){
    echo "$key:$value" ."<br>";
}

// question 8

$colors = ["red","blue","green"];
if(!in_array("yellow",$colors)){
    echo " Not Found .<br>";

}
else{
    echo "found .<br><br>" ;
};

// question 9
$numbers = [45,12,89,3,27];

    sort($numbers);
    print_r($numbers);
?>