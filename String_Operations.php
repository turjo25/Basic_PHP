<?php
$str = "Turjo Rahman";
echo $str;
$len = strlen($str);
echo "The lenght of the string is: $len";

//dot = concat string in php
echo "<br>The lenght of the string is ".$len ." thank you";

//word count
echo "<br>";
$count_word = str_word_count($str);
echo "Number of words: ". $count_word;

//string reverse
echo "<br>";
$rev_word = strrev($str);
echo "rev words: ". $rev_word;

//searching string position
echo "<br>";
$pos = strpos($str,"R");
echo "pos of the word is: ". $pos;

//replace any given string
echo "<br>";
$str = "that that that";
$repstr = str_replace("is","at",$str);
echo "New string is: ".$repstr;