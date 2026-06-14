<?php
date_default_timezone_set('Europe/Moscow');

// Данные студента (шаблон)
$header_name = 'Титкин Степан';
$header_group = '241-351';
$lab_number = 6;

// Список задач
$tasks = [
    'area' => 'Площадь треугольника',
    'perimeter' => 'Периметр треугольника',
    'volume' => 'Объём параллелепипеда',
    'average' => 'Среднее арифметическое',
    'hypotenuse' => 'Гипотенуза треугольника',
    'quadratic' => 'Квадратное уравнение (D)'
];

// Генерация случайных чисел для полей A, B, C
function generateRandomValue() {
    return mt_rand(0, 10000) / 100; // от 0 до 100 с двумя знаками
}

// Инициализация начальных значений
$default_A = generateRandomValue();
$default_B = generateRandomValue();
$default_C = generateRandomValue();

// Обработка формы
$form_submitted = isset($_POST['A']);
$result = null;
$out_text = '';
$test_passed = false;
$show_form = true;

if ($form_submitted) {

    $fio = $_POST['FIO'] ?? '';
    $group = $_POST['GROUP'] ?? '';
    $about = $_POST['ABOUT'] ?? '';
    $task = $_POST['TASK'] ?? '';
    $A = (float)str_replace(',', '.', $_POST['A'] ?? 0);
    $B = (float)str_replace(',', '.', $_POST['B'] ?? 0);
    $C = (float)str_replace(',', '.', $_POST['C'] ?? 0);
    $user_answer = trim($_POST['answer'] ?? '');
    $email = $_POST['MAIL'] ?? '';
    $send_mail = isset($_POST['send_mail']);
    $display_mode = $_POST['display_mode'] ?? 'browser';
    
    // Вычисление результата в зависимости от задачи
    switch ($task) {
        case 'area':
            $p = ($A + $B + $C) / 2;
            $result = round(sqrt($p * ($p - $A) * ($p - $B) * ($p - $C)), 3);
            break;
        case 'perimeter':
            $result = round($A + $B + $C, 3);
            break;
        case 'volume':
            $result = round($A * $B * $C, 3);
            break;
        case 'average':
            $result = round(($A + $B + $C) / 3, 3);
            break;
        case 'hypotenuse':
            $result = round(sqrt($A * $A + $B * $B), 3);
            break;
        case 'quadratic':
            $result = round($B * $B - 4 * $A * $C, 3);
            break;
        default:
            $result = 0;
    }
    
    // Сравнение результатов
    $user_answer_float = (float)str_replace(',', '.', $user_answer);
    $test_passed = ($user_answer_float == $result);
    
    // Формирование отчёта
    $out_text = "ФИО: {$fio}<br>";
    $out_text .= "Группа: {$group}<br>";
    if (!empty($about)) {
        $out_text .= "<br>{$about}<br>";
    }
    $out_text .= "<br>Решаемая задача: " . $tasks[$task] . "<br>";
    $out_text .= "Входные данные: A = {$A}, B = {$B}, C = {$C}<br>";
    $out_text .= "Ваш ответ: " . ($user_answer !== '' ? $user_answer : 'не указан') . "<br>";
    $out_text .= "Вычисленный результат: {$result}<br><br>";
    
    if ($user_answer === '') {
        $out_text .= "<b>Задача самостоятельно решена не была</b><br>";
    } elseif ($test_passed) {
        $out_text .= "<b style='color: green;'>ТЕСТ ПРОЙДЕН</b><br>";
    } else {
        $out_text .= "<b style='color: red;'>ОШИБКА: ТЕСТ НЕ ПРОЙДЕН!</b><br>";
    }
    

    if ($send_mail && !empty($email)) {
        $mail_subject = 'Результаты тестирования';
        $mail_body = str_replace('<br>', "\r\n", strip_tags($out_text));
        $headers = "From: test@mospolytech.ru\r\n" .
                   "Content-Type: text/plain; charset=utf-8\r\n";
        mail($email, $mail_subject, $mail_body, $headers);
        
        $out_text .= "<br>Результаты теста были автоматически отправлены на e-mail: {$email}<br>";
    }
    
    $show_form = false;
}

if (!$form_submitted || isset($_GET['repeat'])) {
    $show_form = true;

    if (isset($_GET['F'])) {
        $saved_fio = $_GET['F'];
        $saved_group = $_GET['G'];
    } else {
        $saved_fio = '';
        $saved_group = '';
    }
    // Генерация новых случайных чисел
    $default_A = generateRandomValue();
    $default_B = generateRandomValue();
    $default_C = generateRandomValue();
}

// Определение режима отображения
$display_mode = $_POST['display_mode'] ?? $_GET['mode'] ?? 'browser';
$is_print_mode = ($display_mode == 'print');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $header_name ?>, <?= $header_group ?>, ЛР №<?= $lab_number ?></title>
    <link rel="stylesheet" href="styles.css">
    <?php if ($is_print_mode): ?>
    <link rel="stylesheet" href="print.css">
    <?php endif; ?>
    <script>
    function toggleEmailField(checkbox) {
        var emailContainer = document.getElementById('email-container');
        if (checkbox.checked) {
            emailContainer.style.display = 'block';
        } else {
            emailContainer.style.display = 'none';
        }
    }
    </script>
</head>
<body class="<?= $is_print_mode ? 'print-mode' : '' ?>">
    <header>
        <div class="header-top">
            <img src="https://mospolytech.ru/upload/medialibrary/5fa/Logo_Polytech_rus_main.jpg" 
                 alt="Логотип" class="logo">
            <div class="student-info">
                <?= $header_name ?>, <?= $header_group ?><br>
                Лабораторная работа №<?= $lab_number ?>
            </div>
        </div>
    </header>

    <main>
        <div class="content-wrapper">
            <?php if ($show_form): ?>
                <h2>Математический тест</h2>
                
                <form name="test_form" method="post" action="/" class="test-form">
                    <div class="form-group">
                        <label>ФИО:</label>
                        <input type="text" name="FIO" value="<?= htmlspecialchars($saved_fio ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Номер группы:</label>
                        <input type="text" name="GROUP" value="<?= htmlspecialchars($saved_group ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Немного о себе:</label>
                        <textarea name="ABOUT" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Значение A:</label>
                        <input type="text" name="A" value="<?= $default_A ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Значение B:</label>
                        <input type="text" name="B" value="<?= $default_B ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Значение C:</label>
                        <input type="text" name="C" value="<?= $default_C ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Тип задачи:</label>
                        <select name="TASK" required>
                            <?php foreach ($tasks as $key => $name): ?>
                                <option value="<?= $key ?>"><?= $name ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Ваш ответ:</label>
                        <input type="text" name="answer" placeholder="Введите ответ">
                    </div>
                    
                    <div class="form-group">
                        <label>Режим отображения:</label>
                        <select name="display_mode">
                            <option value="browser">Версия для просмотра в браузере</option>
                            <option value="print">Версия для печати</option>
                        </select>
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" name="send_mail" onclick="toggleEmailField(this)">
                            Отправить результат теста по e-mail
                        </label>
                    </div>
                    
                    <div id="email-container" style="display: none;">
                        <div class="form-group">
                            <label>Ваш e-mail:</label>
                            <input type="email" name="MAIL" placeholder="example@mail.ru">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="submit-btn">Проверить</button>
                    </div>
                </form>
                
            <?php else: ?>
                <h2>Результаты тестирования</h2>
                
                <div class="results">
                    <?= $out_text ?>
                </div>
                
                <?php if (!$is_print_mode): ?>
                    <div class="repeat-section">
                        <a href="?repeat=1&F=<?= urlencode($fio ?? '') ?>&G=<?= urlencode($group ?? '') ?>&mode=<?= $display_mode ?>" 
                           class="repeat-btn">Повторить тест</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <?= $header_name ?>, <?= $header_group ?> | Лабораторная работа №<?= $lab_number ?> | <?= date('d.m.Y H:i:s') ?>
    </footer>
</body>
</html>