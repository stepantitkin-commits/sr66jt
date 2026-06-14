<?php
session_start();
date_default_timezone_set('Europe/Moscow');

if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

$res = '';
$expression = '';

function isnum($x) {
    if ($x === '' || $x === null) return false;

    $point_count = 0;

    for ($i = 0; $i < strlen($x); $i++) {
        $char = $x[$i];

        if (
            $char !== '0' && $char !== '1' && $char !== '2' &&
            $char !== '3' && $char !== '4' && $char !== '5' &&
            $char !== '6' && $char !== '7' && $char !== '8' &&
            $char !== '9' && $char !== '.'
        ) {
            return false;
        }

        if ($char === '.') {
            $point_count++;
            if ($point_count > 1) return false;
        }
    }

    if ($x[0] === '.' || $x[strlen($x) - 1] === '.') return false;

    return true;
}

function calculate($val) {
    $val = str_replace(' ', '', $val);

    if ($val === '') return 'Выражение не задано!';

    if (isnum($val)) return $val;

    $args = explode('+', $val);
    if (count($args) > 1) {
        $sum = 0;

        for ($i = 0; $i < count($args); $i++) {
            $arg = calculate($args[$i]);

            if (!isnum($arg)) return $arg;

            $sum += (float)$arg;
        }

        return (string)$sum;
    }

    $args = explode('-', $val);
    if (count($args) > 1) {
        $first = calculate($args[0]);

        if (!isnum($first)) return $first;

        $result = (float)$first;

        for ($i = 1; $i < count($args); $i++) {
            $arg = calculate($args[$i]);

            if (!isnum($arg)) return $arg;

            $result -= (float)$arg;
        }

        return (string)$result;
    }

    $args = explode('*', $val);
    if (count($args) > 1) {
        $result = 1;

        for ($i = 0; $i < count($args); $i++) {
            $arg = calculate($args[$i]);

            if (!isnum($arg)) return $arg;

            $result *= (float)$arg;
        }

        return (string)$result;
    }

    $val = str_replace(':', '/', $val);

    $args = explode('/', $val);
    if (count($args) > 1) {
        $first = calculate($args[0]);

        if (!isnum($first)) return $first;

        $result = (float)$first;

        for ($i = 1; $i < count($args); $i++) {
            $arg = calculate($args[$i]);

            if (!isnum($arg)) return $arg;

            if ((float)$arg == 0) {
                return 'Деление на ноль!';
            }

            $result /= (float)$arg;
        }

        return (string)$result;
    }

    return 'Недопустимые символы в выражении!';
}

function sqValidator($val) {
    $open = 0;

    for ($i = 0; $i < strlen($val); $i++) {
        if ($val[$i] === '(') {
            $open++;
        } elseif ($val[$i] === ')') {
            $open--;

            if ($open < 0) {
                return false;
            }
        }
    }

    return $open === 0;
}

function calculateSq($val) {
    $val = str_replace(' ', '', $val);

    if ($val === '') return 'Выражение не задано!';

    if (!sqValidator($val)) {
        return 'Неправильная расстановка скобок!';
    }

    $start = strpos($val, '(');

    if ($start === false) {
        return calculate($val);
    }

    $open = 1;
    $end = $start + 1;

    while ($open > 0 && $end < strlen($val)) {
        if ($val[$end] === '(') {
            $open++;
        } elseif ($val[$end] === ')') {
            $open--;
        }

        if ($open > 0) {
            $end++;
        }
    }

    $left = substr($val, 0, $start);
    $middle = substr($val, $start + 1, $end - $start - 1);
    $right = substr($val, $end + 1);

    $middle_result = calculateSq($middle);

    if (!isnum($middle_result)) {
        return $middle_result;
    }

    $new_val = $left . $middle_result . $right;

    return calculateSq($new_val);
}

if (isset($_POST['val'])) {
    $expression = trim($_POST['val']);

    if ($expression !== '') {
        $res = calculateSq($expression);
        $_SESSION['history'][] = $expression . ' = ' . $res;
    } else {
        $res = 'Выражение не задано!';
        $_SESSION['history'][] = 'Пустое выражение = ' . $res;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Титкин Степан, 241-351, ЛР №10</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-top">
            <img src="https://mospolytech.ru/upload/medialibrary/5fa/Logo_Polytech_rus_main.jpg" 
                 alt="Логотип" class="logo">
            <div class="student-info">
                Титкин Степан, 241-351<br>
                Лабораторная работа №10
            </div>
        </div>
    </header>

    <main>
        <div class="content-wrapper">
            <h2>Арифметический калькулятор</h2>

            <?php if ($res !== ''): ?>
                <div class="result-box <?= isnum($res) ? 'success' : 'error' ?>">
                    <?php if (isnum($res)): ?>
                        <strong>Результат:</strong>
                        <?= htmlspecialchars($expression) ?> =
                        <span class="result-value"><?= htmlspecialchars($res) ?></span>
                    <?php else: ?>
                        <strong>Ошибка:</strong>
                        <?= htmlspecialchars($res) ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="" class="calc-form">
                <div class="form-group">
                    <label for="val">Введите выражение:</label>
                    <input type="text" id="val" name="val"
                           placeholder="Например: (2+3)*4"
                           value="<?= htmlspecialchars($expression) ?>"
                           autocomplete="off">
                </div>

                <div class="button-group">
                    <button type="submit" class="btn submit-btn">Вычислить</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p><strong>История вычислений:</strong></p>

            <?php if (empty($_SESSION['history'])): ?>
                <p class="history-empty">История пока пуста</p>
            <?php else: ?>
                <?php foreach ($_SESSION['history'] as $record): ?>
                    <p class="history-item"><?= htmlspecialchars($record) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>

            <p class="footer-info">
                Титкин Степан, 241-351 | Лабораторная работа №10 | <?= date('d.m.Y H:i:s') ?>
            </p>
        </div>
    </footer>
</body>
</html>