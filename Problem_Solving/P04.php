<?php
$score = 85;
if ($score >= 90 and $score <= 100) {
    echo "Your grade is: A";
} else if ($score >= 80 and $score <= 89) {
    echo "Your grade is: B";
} else if ($score >= 70 and $score <= 79) {
    echo "Your grade is: C";
}else if($score>=60 and $score<=69){
    echo "Your grade is: D";
}else{
    echo "Your grade is: F";
}
