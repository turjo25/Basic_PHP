<?php
//constant variable declaration
define('PI',3.14);
echo PI;

echo "<br>";
echo "hello world";
echo "<br>";

//variables in php
$variable = 10;
echo "this is my first varibale: ";
echo $variable;
echo "<br>";//we can use html tags in php

//operators
$num1 = 10;
$num2 = 20;
$sum = $num1+$num2;
echo "The sum is: ";
echo $sum;

//comparison operator
echo "The bool value of 1 == 4: ";
echo 1==4;
echo "<br>";

echo "The bool value of 1 != 4: ";
echo var_dump(1!=4);
echo "<br>";

echo "The bool value of 1 >= 4: ";
echo var_dump(1>=4);
echo "<br>";

echo "The bool value of 1 <= 4: ";
echo var_dump(1<=4);
echo "<br>";

echo "The bool value of 1 > 4: ";
echo var_dump(1>4);
echo "<br>";

echo "The bool value of 1 < 4: ";
echo var_dump(1<4);
echo "<br>";


//logical operator
//&&,||,!,xor
$type = (true xor false);
echo var_dump($type);
//xor needs one ture or one false at a time to be true
echo "<br>";


//datatypes
//String
$st = "I am a string";
echo var_dump($st);
echo "<br>";

//int
$st = 6;
echo var_dump($st);
echo "<br>";

//float
$st = 5.1;
echo var_dump($st);
echo "<br>";

//boolean
$st = true;
echo var_dump($st);
echo "<br>";

//conditional statement
//if-else

?>
