<?php

$start_value = 22;
$encounting = 24;         // Количество вычисляемых значений
$step = 0.5;
$min_value = -1000;
$max_value = 500;
$type = 'E';

$sum = 0;
$count_valid = 0;
$min = null;
$max = null;
$results = [];

$x = $start_value;


for ($i = 0; $i < $encounting; $i++, $x += $step) {
    
    if ($x <= 10) {
        $f = 3 * pow($x, 3) + 2;
    } elseif ($x > 10 && $x < 20) {
        $f = 5 * $x + 7;
    } else { // x >= 20
        if ($x == 22) {
            $f = 'error';
        } else {
            $f = $x / (22 - $x);
        }
    }

    if (is_numeric($f)) {
        $f = round($f, 3);
        
        if ($f >= $max_value || $f <= $min_value) {
            break;
        }
        
        $sum += $f;
        $count_valid++;
        if ($min === null || $f < $min) $min = $f;
        if ($max === null || $f > $max) $max = $f;
    }

    $results[] = [$x, $f];
}

$average = ($count_valid > 0) ? round($sum / $count_valid, 3) : 'N/A';

$type_names = [
    'A' => 'Простая верстка',
    'B' => 'Маркированный список',
    'C' => 'Нумерованный список',
    'D' => 'Табличная верстка',
    'E' => 'Блочная верстка'
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Титкин Степан, 241-351, ЛР №2 (Вар. 3)</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <img src="https://mospolytech.ru/upload/medialibrary/5fa/Logo_Polytech_rus_main.jpg" 
             alt="Логотип" class="logo">
        <div class="student-info">
            Титкин Степан, 241-351<br>
            Лабораторная работа №2. Вариант 3
        </div>
    </header>

    <main>
        <div class="content-wrapper">
            <h2>Результаты табулирования функции</h2>
            
            <?php
            switch ($type) {
                case 'A':
                    foreach ($results as $index => $data) {
                        echo "f({$data[0]}) = {$data[1]}";
                        if ($index < count($results) - 1) echo "<br>";
                    }
                    break;
                    
                case 'B':
                    echo "<ul>";
                    foreach ($results as $data) {
                        echo "<li>f({$data[0]}) = {$data[1]}</li>";
                    }
                    echo "</ul>";
                    break;
                    
                case 'C':
                    echo "<ol>";
                    foreach ($results as $data) {
                        echo "<li>f({$data[0]}) = {$data[1]}</li>";
                    }
                    echo "</ol>";
                    break;
                    
                case 'D':
                    echo '<table class="result-table">';
                    echo '<tr><th>№</th><th>x</th><th>f(x)</th></tr>';
                    $row_num = 1;
                    foreach ($results as $data) {
                        echo "<tr><td>{$row_num}</td><td>{$data[0]}</td><td>{$data[1]}</td></tr>";
                        $row_num++;
                    }
                    echo '</table>';
                    break;
                    
                case 'E':
                    echo '<div class="block-container">';
                    foreach ($results as $data) {
                        echo "<div class='func-block'>f({$data[0]}) = {$data[1]}</div>";
                    }
                    echo '</div>';
                    break;
            }
            ?>
            
            <div class="stats">
                <h3>Статистика по значениям функции:</h3>
                <p>Максимальное значение: <?= $max ?? '—' ?></p>
                <p>Минимальное значение: <?= $min ?? '—' ?></p>
                <p>Среднее арифметическое: <?= $average ?></p>
                <p>Сумма значений: <?= round($sum, 3) ?></p>
            </div>
        </div>
    </main>

    <footer>
        Тип верстки: <?= $type_names[$type] ?> | Титкин Степан, 241-351
    </footer>
</body>
</html>