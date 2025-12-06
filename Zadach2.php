<?php
function isPerfect(int $number): bool {
    if ($number <= 1) {
        return false; 
    }
    $sum = 0;
    for ($i = 1; $i <= $number / 2; $i++) {
        if ($number % $i == 0) {
            $sum += $i;
        }
    }
    return $sum == $number;
}

function findPerfectNumbers(array $array): array {
    $perfectNumbers = [];
    foreach ($array as $num) {
        if (isPerfect($num)) {
            $perfectNumbers[] = $num; 
        }
    }
    return $perfectNumbers;
}

$numbers = [52, 3, 28, 89, 6, 56, 322];
$perfectNumbers = findPerfectNumbers($numbers);
echo "Совершенные числа: " . implode(', ', $perfectNumbers);