<?php

/**
 * Example: Fibonacci Series
 */

function fibonacci(int $number) {
    $a = 0;
    $b = 1;
    $series = [];

    for($i=0; $i<$number; $i++) {
        $series[] = $a;

        $temp = $a + $b;
        $a = $b;
        $b = $temp;
    }

    return implode(",", $series);
}

echo fibonacci(8);

