<?php

/**
 * Example: Reverse String
 */
function reverseString(string $string) {
    $arr = str_split($string);
    $result = '';
    for ($i = count($arr)-1; $i >= 0; $i--) {
        $result .= $arr[$i];
    }

    return $result;
}

echo reverseString("Car");