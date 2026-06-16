<?php

/**
 * Example: Find 2nd Largest Number in given array
 */

function secondLargestNumber(array $array) {
    $largest = PHP_INT_MIN;
    $second = PHP_INT_MIN;

    foreach ($array as $value) {
        if ($largest < $value) {
            $second = $largest;
            $largest = $value;
        } else if ($value > $second && $value != $largest) {
            $second = $value;
        }
    }
    
    return $second;
}

$array = [5, 1, 20, 3, 7];

echo secondLargestNumber($array);
