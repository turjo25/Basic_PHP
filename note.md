# PHP
HTML er moddhe php likhle eita user dekhte dekhte parbe na. Just code er execution ta show krbe and php er code hidden thakbe.
- PHP code syntax:
```php
<?php
echo "hello world";
?>
```
## Variables in PHP
Variable declare kora hoy `$` sign diye. Php te js and python er moto dynamic varible support kore. Means that, we don't need to declare which type of data a varible will contain. Php will determine it by himself.
```php
<?php
$variable = 10;
echo "this is my first varibale:";
echo $variable;
echo "<br>";
?>
```
- Constant varibale declaration
```php
//constant variable declaration
define('PI',3.14);
echo PI;
```

## Operators in PHP
The operators are:
- Arithmatic Operator: `+ - * /`
- Assignment Operator: `= += -=`
```php
$num1 = 10;
$num2 = 20;
$sum = $num1+$num2;
echo "The sum is: ";
echo $sum;
```
- Comparison Operator: `== != >= <= < >`
- Increment/Decrement Operator:
```php
$num++;
$num--;
++$num;
--$num;
```
- Logical Operator: `and(&&) or(||) xor not(!)`
```php
$type = (true xor false);
echo var_dump($type);
//xor needs one ture or one false at a time to be true
```
> `var_dump($type)` is used for checking the data types of the varible

## Data-Types
The datatypes are:
- Integer
- Float
- String
- Boolean
- Arrray
- Object
```php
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
```

## Conditional Statements
if-else if-else:
```php
if($age == 18){
    echo "Your age is equal to $age";
}else if($age<18){
    echo "$age is too low for eligibility";
}else{
    echo "$age is eligible";
}
```
## Loops
- All the loops:
```php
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
```

## Functions
- Like js function
```php
echo "<br>";
function print_num($number){
    echo "Your number is $number";
}
print_num(45);
```

## String and String Operations
`strlen(str):` return the length of a string.
```php
$str = "Turjo Rahman";
echo $str;
$len = strlen($str);
echo "The lenght of the string is: $len";
```
`(.):` is used for string concatenation.
```php
echo "<br>The lenght of the string is ".$len ." thank you";
```
`str_word_count($str):` is used for counting words
```php
$count_word = str_word_count($str);
echo "Number of words: ". $count_word;
```
`strrev($str):` reverse any given string
```php
$rev_word = strrev($str);
echo "rev words: ". $rev_word;
```
`strpos($str,"R"):` return any word or given letter position
```php
$pos = strpos($str,"R");
echo "pos of the word is: ". $pos;
```
`str_replace("target string portion","what i want to replace",$string):` replace any given string
```php
$str = "that that that";
$repstr = str_replace("is","at",$str);
echo "New string is: ".$repstr;
```

## Associative Array
- Like key-value pair in array
```php
$data = array(
    "first"=>"Turjo",
    "last"=>"Rahman",
    "age"=>23,
);
echo $data["first"];
```
- Other way to create associative array and access it with `foreach loop`:
```php
$car = [
    "brand"=>"ford",
    "model"=>"Mustang",
    "Year"=>1964,
];
foreach($car as $x => $y){
    echo "$x: $y <br>";
}
```