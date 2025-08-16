<?php
function checkPalindrome($text) {
    $textTolower = strtolower($text);
    $rev = strrev($textTolower);
    if($textTolower == $rev){
        echo '"'.$text.'" is a palindrome.';
    }else{
        echo '"'.$text.'" is not a palindrome.';
    }
}
checkPalindrome("TurjoojruT"); 