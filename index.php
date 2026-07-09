<?php

$numbers = [12, 7, 4, 15, 22, 18, 9, 30, 11, 8];

$sum = 0;

$count = 0;

foreach ($numbers as $number) {

    if ($number % 2 == 0) {

        $sum += $number;

        $count++;

    }

}

$average = $sum / $count;

echo "La media dei numeri pari è: " . $average;

?>