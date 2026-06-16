<?php

/**
 * Example: Palindrome
 */
function isPalindrome($string) {
    $str = strtolower($string);

    if ($str === strrev($str)) {
        return $string .' is Palindrome.'
    } 
    
    return $string . ' is not Palindrome.';
}

echo isPalindrome('Madam').'\n';

echo isPalindrome('Monday');