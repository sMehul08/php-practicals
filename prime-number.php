<?php

/**
 * Example: Prime Number Check
 */

function isPrime(int $number) {
    if ($number < 2) {
        return $number . ' is not Prime number.';
    }

    for ($i = 2; $i <= sqrt($number); $i++) {
        if (($number % $i) == 0) {
            return $number . ' is not a Prime number.';
        }
    }

    return $number . ' is a Prime number';
}
echo isPrime(4).'\n';
echo isPrime(5).'\n';
echo isPrime(7).'\n';
echo isPrime(9).'\n';
echo isPrime(11).'\n';
