<?php
function areaCalc($a,$b){
    $area = $a * $b;
    return "The area of a rectangle with length $a and width $b is $area.";
}
echo areaCalc(5,10);