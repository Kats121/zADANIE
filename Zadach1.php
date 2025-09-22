<?php
function alphabeticalOrder($str) {
    $characters = str_split($str);
    sort($characters);
    return implode('', $characters);
}
$inputString = 'alphabetical';
$result = alphabeticalOrder($inputString);
echo $result; 
