<?php
function sum(...$numbers) {
    $total = 0;
    foreach ($numbers as $number) {
        $total += $number;
    }
    return $total;
}
echo sum(1, 2, 3); // Output: 6
echo sum(4, 5);    // Output: 9
function abc($reference)