<?php
$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$newArr = [];
for($i=0;$i<count($numbers);$i++){
    if($numbers[$i] % 2 != 0){
        array_push($newArr,$numbers[$i]);
    }
}
echo "Array <br>";
    echo "(";
    echo "<br>";
foreach($newArr as $x => $y){
    echo "$x => $y". "<br>";
}
echo ")";
