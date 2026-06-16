<?php

/**
 * Example: Factorial
 */

function factorial(int $number) {
    $result = 1;

    for ($i = 1; $i <= $number; $i++) {
        $result *= $i;
    }

    return $result;
}

echo factorial(8);