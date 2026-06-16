<?php

/**
 * Example: Anagram
 */

function isAnagram(string $string1, string $string2) {
    $str1 = strtolower(str_replace(' ', '', $string1));
    $str2 = strtolower(str_replace(' ', '', $string2));

    $arr1 = str_split($str1);
    $arr2 = str_split($str2);

    sort($arr1);
    sort($arr2);

    if ($arr1 === $arr2) {
        return $string1 . ' and ' . $string2 . ' are anagram.';
    }

    return $string1 . ' and ' . $string2 . ' are not anagram.';
}

echo isAnagram('listen', 'silent').'\n';

echo isAnagram('Car race', 'Race Car').'\n';

echo isAnagram('carman', 'camera');