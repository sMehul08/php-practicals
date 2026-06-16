<?php

/**
 * Example: Find Largest Number in given array
 */

function largest(array $array) {
    
    $largest = $array[0];

    foreach ($array as $value) {
        if ($largest < $value) {
            $largest = $value;
        }
    }
    
    return $largest;
}

$array = [5, 1, 20, 3, 7];

echo largest($array);