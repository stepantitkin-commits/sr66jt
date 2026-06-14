<?php
date_default_timezone_set('Europe/Moscow');

function analyzeText($text) {
    $digits = [
        '0' => true, '1' => true, '2' => true, '3' => true, '4' => true,
        '5' => true, '6' => true, '7' => true, '8' => true, '9' => true
    ];

    $punctuation = [
        '.' => true, ',' => true, '!' => true, '?' => true, ':' => true,
        ';' => true, '-' => true, '—' => true, '(' => true, ')' => true,
        '"' => true, "'" => true, '«' => true, '»' => true
    ];

    $total_chars = mb_strlen($text, 'UTF-8');
    $digit_count = 0;
    $punct_count = 0;
    $lower_count = 0;
    $upper_count = 0;
    $letter_count = 0;
    $word = '';
    $words_list = [];

    $delimiters = array_merge([' ', "\n", "\r", "\t"], array_keys($punctuation));

    for ($i = 0; $i < $total_chars; $i++) {
        $char = mb_substr($text, $i, 1, 'UTF-8');

        if (isset($digits[$char])) {
            $digit_count++;
        } elseif (isset($punctuation[$char])) {
            $punct_count++;
        } elseif (isLetter($char)) {
            $letter_count++;

            if (isUpperLetter($char)) {
                $upper_count++;
            } else {
                $lower_count++;
            }
        }

        if (in_array($char, $delimiters) || $i == $total_chars - 1) {
            if ($i == $total_chars - 1 && !in_array($char, $delimiters)) {
                $word .= $char;
            }

            if ($word !== '') {
                $word_lower = mb_strtolower($word, 'UTF-8');

                if (isset($words_list[$word_lower])) {
                    $words_list[$word_lower]++;
                } else {
                    $words_list[$word_lower] = 1;
                }

                $word = '';
            }
        } else {
            $word .= $char;
        }
    }

    ksort($words_list);
    $total_words = array_sum($words_list);

    $symb_counts = [];
    $text_lower = mb_strtolower($text, 'UTF-8');
    $lower_length = mb_strlen($text_lower, 'UTF-8');

    for ($i = 0; $i < $lower_length; $i++) {
        $char = mb_substr($text_lower, $i, 1, 'UTF-8');

        if (isset($symb_counts[$char])) {
            $symb_counts[$char]++;
        } else {
            $symb_counts[$char] = 1;
        }
    }

    ksort($symb_counts);
    ?>

    <div class="result-section">
        <h3>Исходный текст:</h3>
        <div class="source-text">
            <?= nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8')) ?>
        </div>
    </div>

    <div class="result-section">
        <h3>Общая информация о тексте:</h3>
        <table class="info-table">
            <tr>
                <td>Количество символов (включая пробелы):</td>
                <td><strong><?= $total_chars ?></strong></td>
            </tr>
            <tr>
                <td>Количество букв:</td>
                <td><strong><?= $letter_count ?></strong></td>
            </tr>
            <tr>
                <td>Количество строчных букв:</td>
                <td><strong><?= $lower_count ?></strong></td>
            </tr>
            <tr>
                <td>Количество заглавных букв:</td>
                <td><strong><?= $upper_count ?></strong></td>
            </tr>
            <tr>
                <td>Количество знаков препинания:</td>
                <td><strong><?= $punct_count ?></strong></td>
            </tr>
            <tr>
                <td>Количество цифр:</td>
                <td><strong><?= $digit_count ?></strong></td>
            </tr>
            <tr>
                <td>Количество слов:</td>
                <td><strong><?= $total_words ?></strong></td>
            </tr>
        </table>
    </div>

    <div class="result-section">
        <h3>Количество вхождений каждого символа (без учёта регистра):</h3>
        <table class="data-table">
            <tr>
                <th>Символ</th>
                <th>Количество</th>
            </tr>

            <?php foreach ($symb_counts as $char => $count): ?>
                <tr>
                    <td><?= htmlspecialchars($char === ' ' ? 'ПРОБЕЛ' : $char, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $count ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="result-section">
        <h3>Слова и количество их вхождений (по алфавиту):</h3>
        <table class="data-table">
            <tr>
                <th>Слово</th>
                <th>Количество</th>
            </tr>

            <?php foreach ($words_list as $word_item => $count): ?>
                <tr>
                    <td><?= htmlspecialchars($word_item, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $count ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <?php
}

function isLetter($char) {
    return preg_match('/^[a-zа-яё]$/iu', $char);
}

function isUpperLetter($char) {
    return mb_strtoupper($char, 'UTF-8') === $char &&
           mb_strtolower($char, 'UTF-8') !== $char;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результаты анализа - Титкин Степан, 241-351</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-top">
            <img src="https://mospolytech.ru/upload/medialibrary/5fa/Logo_Polytech_rus_main.jpg" 
                 alt="Логотип" class="logo">
            <div class="student-info">
                Титкин Степан, 241-351<br>
                Лабораторная работа №8
            </div>
        </div>
    </header>

    <main>
        <div class="content-wrapper">
            <h2>Результаты анализа текста</h2>

            <?php if (!isset($_POST['data']) || trim($_POST['data']) === ''): ?>
                <div class="error-message">
                    <p>Нет текста для анализа</p>
                </div>
            <?php else: ?>
                <?php analyzeText($_POST['data']); ?>
            <?php endif; ?>

            <div class="button-group">
                <a href="index.html" class="btn back-btn">Другой анализ</a>
            </div>
        </div>
    </main>

    <footer>
        Титкин Степан, 241-351 | Лабораторная работа №8 | <?= date('d.m.Y H:i:s') ?>
    </footer>
</body>
</html>