<?php
function alphabeticalOrder(str) {
    $Characters = str_split($str);
    sort($characters);
    return implode('', $Characters);
}
$inputString = 'alphabetical';
$result = alphabeticalOrder($inputString);
echo $result; 
