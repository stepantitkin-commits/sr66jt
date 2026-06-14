<?php

date_default_timezone_set('Europe/Moscow');
$student_name = 'Титкин Степан';
$student_group = '241-351';
$lab_number = 5;

$html_type = isset($_GET['html_type']) ? $_GET['html_type'] : 'TABLE';
$content = isset($_GET['content']) ? (int)$_GET['content'] : null;

function outNumAsLink($x) {
    if ($x >= 2 && $x <= 9) {
        return '<a href="?content=' . $x . 
               (isset($_GET['html_type']) ? '&html_type=' . $_GET['html_type'] : '') . 
               '" class="num-link">' . $x . '</a>';
    }
    return $x;
}

function outRow($n) {
    $result = '';
    for ($i = 2; $i <= 9; $i++) {
        $result .= outNumAsLink($n) . ' × ' . outNumAsLink($i) . ' = ' . outNumAsLink($n * $i) . '<br>';
    }
    return $result;
}

function outFullTable($html_type) {
    $result = '';
    if ($html_type == 'TABLE') {
        // ========== ТАБЛИЧНАЯ ВЕРСТКА ==========
        $result .= '<table class="multiplication-table">';
        $result .= '<thead>';
        $result .= '<tr>';
        for ($i = 2; $i <= 9; $i++) {
            $result .= '<th class="table-header">Столбец ' . $i . '</th>';
        }
        $result .= '</tr>';
        $result .= '</thead>';
        $result .= '<tbody>';
        
        // Строки для множителей от 2 до 9
        for ($multiplier = 2; $multiplier <= 9; $multiplier++) {
            $result .= '<tr>';
            for ($col = 2; $col <= 9; $col++) {
                $result .= '<td class="table-cell">';
                $result .= outNumAsLink($col) . ' × ' . outNumAsLink($multiplier) . ' = ' . outNumAsLink($col * $multiplier);
                $result .= '</td>';
            }
            $result .= '</tr>';
        }
        
        $result .= '</tbody>';
        $result .= '</table>';
    } else {
        // ========== БЛОЧНАЯ ВЕРСТКА (карточки) ==========
        $result .= '<div class="block-container">';
        for ($i = 2; $i <= 9; $i++) {
            $result .= '<div class="block-column">';
            $result .= '<div class="block-header">Столбец ' . $i . '</div>';
            $result .= '<div class="block-content">';
            $result .= outRow($i);
            $result .= '</div>';
            $result .= '</div>';
        }
        $result .= '</div>';
    }
    return $result;
}

function outSingleColumn($n, $html_type) {
    $result = '';
    if ($html_type == 'TABLE') {
        // ========== ТАБЛИЧНАЯ ВЕРСТКА (один столбец) ==========
        $result .= '<table class="multiplication-table single">';
        $result .= '<thead>';
        $result .= '<tr><th class="table-header">Столбец ' . $n . '</th></tr>';
        $result .= '</thead>';
        $result .= '<tbody>';
        for ($i = 2; $i <= 9; $i++) {
            $result .= '<tr>';
            $result .= '<td class="table-cell">';
            $result .= outNumAsLink($n) . ' × ' . outNumAsLink($i) . ' = ' . outNumAsLink($n * $i);
            $result .= '</td>';
            $result .= '</tr>';
        }
        $result .= '</tbody>';
        $result .= '</table>';
    } else {
        // ========== БЛОЧНАЯ ВЕРСТКА (один столбец) ==========
        $result .= '<div class="single-block-container">';
        $result .= '<div class="single-block-column">';
        $result .= '<div class="block-header">Столбец ' . $n . '</div>';
        $result .= '<div class="block-content">';
        $result .= outRow($n);
        $result .= '</div>';
        $result .= '</div>';
        $result .= '</div>';
    }
    return $result;
}

$info = '';
if ($html_type == 'TABLE') {
    $info = 'Табличная верстка (тег &lt;table&gt;). ';
} else {
    $info = 'Блочная верстка (тег &lt;div&gt; + Flexbox). ';
}

if ($content === null) {
    $info .= 'Таблица умножения полностью.';
    $table_title = 'Вся таблица умножения';
} else {
    $info .= 'Столбец таблицы умножения на ' . $content . '.';
    $table_title = 'Таблица умножения на ' . $content;
}

$datetime = date('d.m.Y H:i:s');

function isMenuSelected($type, $current_type) {
    return (isset($_GET['html_type']) && $type == $current_type);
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
        <div class="header-top">
            <img src="https://mospolytech.ru/upload/medialibrary/5fa/Logo_Polytech_rus_main.jpg" 
                 alt="Логотип" class="logo">
            <div class="student-info">
                <?= $student_name ?>, <?= $student_group ?><br>
                Лабораторная работа №<?= $lab_number ?>
            </div>
        </div>

        <div class="main-menu">
            <?php
            $link = '?html_type=TABLE';
            if ($content !== null) $link .= '&content=' . $content;
            $selected = isMenuSelected('TABLE', $html_type) ? 'selected' : '';
            echo '<a href="' . $link . '" class="menu-item ' . $selected . '">Табличная верстка</a>';
            
            $link = '?html_type=DIV';
            if ($content !== null) $link .= '&content=' . $content;
            $selected = isMenuSelected('DIV', $html_type) ? 'selected' : '';
            echo '<a href="' . $link . '" class="menu-item ' . $selected . '">Блочная верстка</a>';
            ?>
        </div>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <h3>Выберите таблицу</h3>
            <div class="side-menu">
                <?php
                $link = '?';
                if (isset($_GET['html_type'])) $link .= 'html_type=' . $html_type;
                $selected = !isset($_GET['content']) ? 'selected' : '';
                echo '<a href="' . $link . '" class="side-menu-item ' . $selected . '">Всё</a>';
                
                for ($i = 2; $i <= 9; $i++) {
                    $link = '?content=' . $i;
                    if (isset($_GET['html_type'])) $link .= '&html_type=' . $html_type;
                    $selected = (isset($_GET['content']) && $content == $i) ? 'selected' : '';
                    echo '<a href="' . $link . '" class="side-menu-item ' . $selected . '">' . $i . '</a>';
                }
                ?>
            </div>
        </aside>

        <main class="content">
            <div class="content-wrapper">
                <h2><?= $table_title ?></h2>
                
                <?php
                if ($content === null) {
                    echo outFullTable($html_type);
                } else {
                    echo outSingleColumn($content, $html_type);
                }
                ?>
            </div>
        </main>
    </div>

    <footer>
        <?= $info ?> | <?= $datetime ?> | <?= $student_name ?>, <?= $student_group ?>
    </footer>
</body>
</html>