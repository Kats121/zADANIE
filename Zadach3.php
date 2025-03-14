<?php
function mostRecent($text) {
    if (strlen($text) > 1000) {
        return "Ошибка";
    }
    $words = str_word_count(mb_strtolower($text), 1);
    $wordCount = array_count_values($words);
    $mostFrequentWord = null;
    $maxCount = 0;
    foreach ($wordCount as $word => $count) {
        if ($count > $maxCount || ($count == $maxCount && $mostFrequentWord !== null)) {
            $mostFrequentWord = $word;
            $maxCount = $count;
        }
    }
    return $mostFrequentWord;
}
$text = "Привет, это тест. Это текст для тестирования функции. Привет.";
$result = mostRecent($text);
echo "Самое часто встречающееся слово: " . $result; 
