<?php
$capitals = [ 
    "USA" => "Washington D.C.", 
    "Japan" => "Tokyo", 
    "Bangladesh" => "Dhaka" 
]; 

$country = "USA"; 
$userGuess = "Wa"; 

//foreach($capitals as $x => $y){
    if($capitals["$country"] == $userGuess){
        echo "Correct! The capital of $country is $userGuess.";
    }else{
        echo "Wrong! The capital of $country is $capitals[$country].";
    }
//}
 