<?php
$student_name = 'Титкин Степан';
$student_group = '241-351';
$lab_number = 4;


$tables_data = [
    'C1*C2*C3#C4*C5*C6#C7*C8*C9',
    'Имя*Возраст*Город#Анна*22*Москва#Петр*35*СПб#Ольга*28*Казань',
    'Товар*Цена*Кол-во#Хлеб*50*10#Молоко*90*5#Сыр*250*3#Масло*180*4',
    'Страна*Столица*Население#Россия*Москва*12.6#Франция*Париж*2.2#Япония*Токио*14.0',
    'Месяц*Дней#Январь*31#Февраль*28#Март*31#Апрель*30',
    'Планета*Диаметр*Спутники#Земля*12742*1#Марс*6779*2#Юпитер*139820*79',
    'A*B*C*D#1*2*3*4#5*6*7*8#9*10*11*12',
    '',
    'X1*Y1*Z1#X2*Y2*Z2#X3*Y3*Z3#X4*Y4*Z4#X5*Y5*Z5',
    'Фрукт*Цвет*Вкус#Яблоко*Красное*Сладкий#Лимон*Желтый*Кислый#Киви*Зеленый*Кисло-сладкий',
    'Буква*Цифра#A*1#B*2#C*3#D*4#E*5',
    'Один*Два*Три#11*12*13#21*22*23#31*32*33'
];


$columns_count = 2;

/**
 * Функция формирования содержимого отдельной строки таблицы
 * @param string $data Строка вида "C1*C2*C3"
 * @param int $cols Необходимое количество колонок
 * @return string HTML-код строки таблицы
 */
function getTR($data, $cols) {
    $cells = explode('*', $data);
    
    if (count($cells) == 1 && empty($cells[0])) {
        return '';
    }
    
    if (count($cells) > $cols) {
        $cells = array_slice($cells, 0, $cols);
    } else {
        while (count($cells) < $cols) {
            $cells[] = '';
        }
    }
    
    // Формируем HTML-код строки
    $html = '<tr>';
    foreach ($cells as $cell) {
        $html .= '<td>' . htmlspecialchars($cell) . '</td>';
    }
    $html .= '</tr>';
    
    return $html;
}

/**
 * Функция вывода HTML-кода таблицы по её структуре
 * @param string $structure Структура таблицы
 * @param int $cols Количество колонок
 * @return bool true если таблица выведена, false в противном случае
 */
function outTable($structure, $cols) {
    $rows = explode('#', $structure);
    
    if (count($rows) == 1 && empty($rows[0])) {
        echo '<p class="warning">В таблице нет строк</p>';
        return false;
    }

    $rows_html = '';
    $has_valid_rows = false;
    
    foreach ($rows as $row) {
        $tr_html = getTR($row, $cols);
        if (!empty($tr_html)) {
            $rows_html .= $tr_html;
            $has_valid_rows = true;
        }
    }
    
    if (!$has_valid_rows) {
        echo '<p class="warning">В таблице нет строк с ячейками</p>';
        return false;
    }
    
    // Выводим таблицу
    echo '<table class="data-table">' . $rows_html . '</table>';
    return true;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $student_name ?>, <?= $student_group ?>, ЛР №<?= $lab_number ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <img src="https://mospolytech.ru/upload/medialibrary/5fa/Logo_Polytech_rus_main.jpg" 
             alt="Логотип" class="logo">
        <div class="student-info">
            <?= $student_name ?>, <?= $student_group ?><br>
            Лабораторная работа №<?= $lab_number ?>
        </div>
    </header>

    <main>
        <div class="content-wrapper">
            <h2>Вывод таблиц по заданным структурам</h2>
            
            <?php if ($columns_count <= 0): ?>
                <p class="error">Неправильное число колонок</p>
            <?php else: ?>
                <?php $table_number = 1; ?>
                <?php foreach ($tables_data as $structure): ?>
                    <h3>Таблица №<?= $table_number ?></h3>
                    <?php 
                    $result = outTable($structure, $columns_count);
                    if ($result !== false) {
                        $table_number++;
                    }
                    ?>
                    <hr class="table-separator">
                <?php endforeach; ?>
                
                <?php if ($table_number == 1): ?>
                    <p class="warning">Нет таблиц для отображения</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <?= $student_name ?>, <?= $student_group ?> | Лабораторная работа №<?= $lab_number ?>
    </footer>
</body>
</html>