<?php
$cart = [ 
    ["item" => "Laptop", "price" => 1200, "quantity" => 1], 
    ["item" => "Mouse", "price" => 25, "quantity" => 2], 
    ["item" => "Keyboard", "price" => 75, "quantity" => 1] 
];
$sum = 0;
foreach($cart as $c){
    foreach($c as $x => $y){
        $subt = $c["price"] * $c["quantity"];
        echo "$x: $y, ";
    }
    echo "Subtotal: $subt <br>";
    $sum += $subt;
}
echo "Total Cart Value: $sum";