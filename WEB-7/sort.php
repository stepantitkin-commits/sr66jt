<?php
date_default_timezone_set('Europe/Moscow');

// Проверка наличия данных
if (!isset($_POST['element0'])) {
    echo '<p class="error">Массив не задан, сортировка невозможна.</p>';
    exit();
}

$arrLength = (int)$_POST['arrLength'];
$arr = [];
$valid = true;
$error_message = '';

// Валидация и формирование массива
for ($i = 0; $i < $arrLength; $i++) {
    $value = trim($_POST['element' . $i] ?? '');
    
    if ($value === '') {
        $valid = false;
        $error_message = 'Элемент массива "' . $value . '" - не число';
        break;
    }
    
    if (!is_numeric($value)) {
        $valid = false;
        $error_message = 'Элемент массива "' . $value . '" - не число';
        break;
    }
    
    $arr[] = (float)$value;
}

$algorithm_names = [
    'selection' => 'Сортировка выбором',
    'bubble' => 'Пузырьковый алгоритм',
    'shaker' => 'Шейкерная сортировка',
    'shell' => 'Алгоритм Шелла',
    'gnome' => 'Алгоритм садового гнома',
    'quick' => 'Быстрая сортировка',
    'php' => 'Встроенная функция PHP'
];

$algorithm = $_POST['algorithm'] ?? 'selection';
$algorithm_name = $algorithm_names[$algorithm] ?? 'Сортировка выбором';


$iteration = 0;


function printArrayState($arr, $iteration, $message = '') {
    echo '<div class="iteration-block">';
    echo '<span class="iteration-num">Итерация ' . $iteration . '</span>';
    if ($message) {
        echo '<span class="iteration-msg">' . $message . '</span>';
    }
    echo '<div class="array-state">';
    foreach ($arr as $key => $value) {
        echo '<span class="array-element">[' . $key . '] => ' . $value . '</span>';
    }
    echo '</div>';
    echo '</div>';
}

// Функции сортировки

function selectionSort($arr) {
    global $iteration;
    $n = count($arr);
    
    for ($i = 0; $i < $n - 1; $i++) {
        $min = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            $iteration++;
            if ($arr[$j] < $arr[$min]) {
                $min = $j;
            }
        }
        if ($min != $i) {
            $temp = $arr[$i];
            $arr[$i] = $arr[$min];
            $arr[$min] = $temp;
            $iteration++;
            printArrayState($arr, $iteration, "Поменяли местами [$i] и [$min]");
        }
    }
    return $arr;
}

function bubbleSort($arr) {
    global $iteration;
    $n = count($arr);
    
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - 1 - $i; $j++) {
            $iteration++;
            if ($arr[$j] > $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
                printArrayState($arr, $iteration, "Поменяли [$j] и [" . ($j + 1) . "]");
            }
        }
    }
    return $arr;
}

function shakerSort($arr) {
    global $iteration;
    $n = count($arr);
    $left = 0;
    $right = $n - 1;
    
    while ($left <= $right) {
        for ($i = $right; $i > $left; $i--) {
            $iteration++;
            if ($arr[$i - 1] > $arr[$i]) {
                $temp = $arr[$i - 1];
                $arr[$i - 1] = $arr[$i];
                $arr[$i] = $temp;
                printArrayState($arr, $iteration, "Обход справа: поменяли [" . ($i - 1) . "] и [$i]");
            }
        }
        $left++;
        
        for ($i = $left; $i < $right; $i++) {
            $iteration++;
            if ($arr[$i] > $arr[$i + 1]) {
                $temp = $arr[$i];
                $arr[$i] = $arr[$i + 1];
                $arr[$i + 1] = $temp;
                printArrayState($arr, $iteration, "Обход слева: поменяли [$i] и [" . ($i + 1) . "]");
            }
        }
        $right--;
    }
    return $arr;
}

function shellSort($arr) {
    global $iteration;
    $n = count($arr);
    
    for ($gap = (int)($n / 2); $gap > 0; $gap = (int)($gap / 2)) {
        for ($i = $gap; $i < $n; $i++) {
            $temp = $arr[$i];
            $j = $i;
            while ($j >= $gap && $arr[$j - $gap] > $temp) {
                $iteration++;
                $arr[$j] = $arr[$j - $gap];
                $j -= $gap;
                printArrayState($arr, $iteration, "Сдвиг при gap=$gap");
            }
            if ($j != $i) {
                $arr[$j] = $temp;
                $iteration++;
                printArrayState($arr, $iteration, "Вставка элемента");
            }
        }
    }
    return $arr;
}

function gnomeSort($arr) {
    global $iteration;
    $n = count($arr);
    $i = 0;
    
    while ($i < $n) {
        $iteration++;
        if ($i == 0 || $arr[$i - 1] <= $arr[$i]) {
            $i++;
        } else {
            $temp = $arr[$i];
            $arr[$i] = $arr[$i - 1];
            $arr[$i - 1] = $temp;
            printArrayState($arr, $iteration, "Поменяли [$i] и [" . ($i - 1) . "], шаг назад");
            $i--;
        }
    }
    return $arr;
}

function quickSortWrapper($arr) {
    global $iteration;
    
    function quickSort(&$arr, $left, $right) {
        global $iteration;
        
        if ($left < $right) {
            $pivot = $arr[(int)(($left + $right) / 2)];
            $i = $left;
            $j = $right;
            
            while ($i <= $j) {
                while ($arr[$i] < $pivot) {
                    $i++;
                    $iteration++;
                }
                while ($arr[$j] > $pivot) {
                    $j--;
                    $iteration++;
                }
                if ($i <= $j) {
                    $temp = $arr[$i];
                    $arr[$i] = $arr[$j];
                    $arr[$j] = $temp;
                    $iteration++;
                    printArrayState($arr, $iteration, "Поменяли [$i] и [$j], опорный=$pivot");
                    $i++;
                    $j--;
                }
            }
            
            quickSort($arr, $left, $j);
            quickSort($arr, $i, $right);
        }
    }
    
    $result = $arr;
    quickSort($result, 0, count($result) - 1);
    return $result;
}

function phpSort($arr) {
    global $iteration;
    $iteration = 1;
    sort($arr);
    printArrayState($arr, $iteration, "Встроенная функция sort()");
    return $arr;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результаты сортировки - Титкин Степан, 241-351</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-top">
            <img src="https://mospolytech.ru/upload/medialibrary/5fa/Logo_Polytech_rus_main.jpg" 
                 alt="Логотип" class="logo">
            <div class="student-info">
                Титкин Степан, 241-351<br>
                Лабораторная работа №7
            </div>
        </div>
    </header>

    <main>
        <div class="content-wrapper">
            <h2><?= $algorithm_name ?></h2>
            
            <div class="input-data">
                <h3>Исходный массив:</h3>
                <div class="array-display">
                    <?php foreach ($arr as $key => $value): ?>
                        <span class="array-element">[<?= $key ?>] => <?= $value ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <?php if (!$valid): ?>
                <div class="error-message">
                    <p><?= $error_message ?></p>
                    <p>Сортировка невозможна.</p>
                </div>
            <?php else: ?>
                <div class="validation-success">
                    <p>✓ Массив проверен, все элементы являются числами. Сортировка возможна.</p>
                </div>
                
                <div class="sorting-process">
                    <h3>Процесс сортировки:</h3>
                    
                    <?php
                    $start_time = microtime(true);
                    
                    switch ($algorithm) {
                        case 'selection':
                            $sorted_arr = selectionSort($arr);
                            break;
                        case 'bubble':
                            $sorted_arr = bubbleSort($arr);
                            break;
                        case 'shaker':
                            $sorted_arr = shakerSort($arr);
                            break;
                        case 'shell':
                            $sorted_arr = shellSort($arr);
                            break;
                        case 'gnome':
                            $sorted_arr = gnomeSort($arr);
                            break;
                        case 'quick':
                            $sorted_arr = quickSortWrapper($arr);
                            break;
                        case 'php':
                            $sorted_arr = phpSort($arr);
                            break;
                        default:
                            $sorted_arr = selectionSort($arr);
                    }
                    
                    $end_time = microtime(true);
                    $execution_time = round($end_time - $start_time, 6);
                    ?>
                </div>
                
                <div class="sorting-result">
                    <h3>Отсортированный массив:</h3>
                    <div class="array-display sorted">
                        <?php foreach ($sorted_arr as $key => $value): ?>
                            <span class="array-element">[<?= $key ?>] => <?= $value ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="sorting-stats">
                    <p class="stats">Сортировка завершена, проведено <?= $iteration ?> итераций.</p>
                    <p class="stats">Сортировка заняла <?= $execution_time ?> секунд.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        Титкин Степан, 241-351 | Лабораторная работа №7 | <?= date('d.m.Y H:i:s') ?>
    </footer>
</body>
</html>