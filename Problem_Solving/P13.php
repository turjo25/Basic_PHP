<?php
$userProfile = [ 
    "firstName" => "John", 
    "lastName" => "Doe", 
    "email" => "john.doe@example.com", 
    "city" => "New York" 
];
foreach($userProfile as $x => $y){
    echo "$x: $y <br>";
}