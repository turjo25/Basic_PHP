<?php
$text = "Hello World";
$cnt = 0;
for ($i = 0; $i < strlen($text); $i++) {
    if ($text[$i]=="a" || $text[$i]=="e" || $text[$i]=="i" || $text[$i]=="o" || $text[$i]=="u" || $text[$i]=="A" || $text[$i]=="E" || $text[$i]=="I" || $text[$i]=="O" || $text[$i]=="U"){
        $cnt++;
    }
}
echo 'The string "' . $text . '" has ' . $cnt . ' vowels.';
