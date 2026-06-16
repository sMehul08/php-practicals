<?php

/**
 * Example: Flatten Multidimensional PHP Array
 */

function flatten($array) {
    $result = [];
    
    foreach ($array as $key => $value) {
        if (is_array($value)) {
            $result = array_merge($result, flatten($value));
        } else {
            $result []= $value;
        }
    }

    return $result;
}

$array = ['a', 'b', [1,3,5], [7, 'c', 'X']];

print_r([
    'original' => $array, 
    'flatten' => flatten($array)
]);
