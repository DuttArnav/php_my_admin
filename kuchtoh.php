<?php

// Simple functions with basic declarations and variables

// Function 1: Add two numbers
function add($a, $b) {
    $result = $a + $b;
    return $result;
}

// Function 2: Subtract two numbers
function subtract($a, $b) {
    $result = $a - $b;
    return $result;
}

// Function 3: Multiply two numbers
function multiply($a, $b) {
    $result = $a * $b;
    return $result;
}

// Function 4: Divide two numbers
function divide($a, $b) {
    $result = $a / $b;
    return $result;
}

// Function 5: Convert to uppercase
function toUpperCase($str) {
    $result = strtoupper($str);
    return $result;
}

// Function 6: Convert to lowercase
function toLowerCase($str) {
    $result = strtolower($str);
    return $result;
}

// Function 7: Get string length
function getLength($str) {
    $length = strlen($str);
    return $length;
}

// Function 8: Check if even
function isEven($num) {
    $check = $num % 2 == 0;
    return $check;
}

// Function 9: Get square
function square($num) {
    $result = $num * $num;
    return $result;
}

// Function 10: Concatenate strings
function joinStrings($str1, $str2) {
    $result = $str1 . $str2;
    return $result;
}

?>
