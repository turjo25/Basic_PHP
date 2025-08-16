<?php

// conditional statement
$age = 11;

if($age>=18){
    echo "You are eligible";
}else{
    echo "You are not eligible";
}
echo "<br>";

if($age == 18){
    echo "Your age is equal to $age";
}else if($age<18){
    echo "$age is too low for eligibility";
}else{
    echo "$age is eligible";
}
echo "<br>";

//Array
//declaration
$myFunction = "Any funtion ";
$myArr = array("Volvo ", 15,$myFunction,"turjo ","rahman ",16);
// echo $myArr[3];
echo "<br>";
// echo count($myArr);//count function diye array er size ber korte parbo
//using loop
//while loop
echo "<br>";
$i=0;
while($i<count($myArr)){
    echo $myArr[$i];
    $i++;
}
//do while loop
echo "<br>";
$i=0;
do{
    echo $myArr[$i];
    $i++;
}while($i<count($myArr));

// for loop 
echo "<br>";
for ($i=0; $i <count($myArr) ; $i++) { 
    echo $myArr[$i];
}

//for each
echo "<br>";
foreach ($myArr as $val) { 
    echo $val;
}

//functions
echo "<br>";
function print_num($number){
    echo "Your number is $number";
}
print_num(45);

// Associative Array
//Like key-value pair in array
$data = array(
    "first"=>"Turjo",
    "last"=>"Rahman",
    "age"=>23,
);
echo $data["first"];
//another way to create associative array
$car = [
    "brand"=>"ford",
    "model"=>"Mustang",
    "Year"=>1964,
];
foreach($car as $x => $y){
    echo "$x: $y <br>";
}