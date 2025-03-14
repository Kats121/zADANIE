<?php
function mostRecent($text) {
    // Проверяем, что длина текста не превышает 1000 символов
    if (strlen($text) > 1000) {
        return "Ошибка: текст не должен превышать 1000 символов.";
    }
    
    // Приводим текст к нижнему регистру и разбиваем его на слова
    $words = str_word_count(mb_strtolower($text), 1);
    
    // Подсчитываем количество вхождений каждого слова
    $wordCount = array_count_values($words);
    
    // Находим слово с максимальным количеством вхождений
    $mostFrequentWord = null;
    $maxCount = 0;

    foreach ($wordCount as $word => $count) {
        // Если текущее слово встречается чаще, чем предыдущее, сохраняем его
        // В противном случае, если количество вхождений одинаковое, сохраняем последнее
        if ($count > $maxCount || ($count == $maxCount && $mostFrequentWord !== null)) {
            $mostFrequentWord = $word;
            $maxCount = $count;
        }
    }
    
    return $mostFrequentWord;
}

// Пример использования функции
$text = "Привет, это тест. Это текст для тестирования функции. Привет.";
$result = mostRecent($text);
echo "Самое часто встречающееся слово: " . $result; // Вывод: Привет
