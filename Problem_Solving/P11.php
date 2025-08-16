<?php
$scores = [88, 92, 75, 68, 95,100,200];
$sum = 0;
$cnt = count($scores);
for($i = 0;$i< $cnt ;$i++){
    $sum += $scores[$i];
}
$avg = $sum/$cnt;
$newAvg = number_format($avg, 1);
echo "The average score is $newAvg .";