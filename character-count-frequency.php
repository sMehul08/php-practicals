<?php

/**
 * Example: Find Character Count Frequency from given string.
 */

function characterFreqCount(string $string) {
    $freq = [];

    $string = strtolower($string);

    for($i = 0; $i < strlen($string); $i++) {
        $char = $string[$i];

        if (isset($freq[$char])) {
            $freq[$char]++;
        } else {
            $freq[$char] = 1;
        }
    }

    return $freq;
}

$string = 'Programming in PHP';

print_r(characterFreqCount($string));