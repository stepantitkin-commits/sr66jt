<?php
// Инициализация хранилища (строка с цифрами)
if (!isset($_GET['store'])) {
    $store = '';
} else {
    $store = $_GET['store'];
}

// Обработка нажатия кнопки
if (isset($_GET['key'])) {
    if ($_GET['key'] !== 'reset') {
        $store .= $_GET['key'];
    } else {
        $store = '';
    }
}


if (!isset($_GET['clicks'])) {
    $clicks = 0;
} else {
    $clicks = (int)$_GET['clicks'];
}


if (isset($_GET['key'])) {
    $clicks++;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Титкин Степан, 241-351, ЛР №3</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <img src="https://mospolytech.ru/upload/medialibrary/5fa/Logo_Polytech_rus_main.jpg" 
             alt="Логотип" class="logo">
        <div class="student-info">
            Титкин Степан, 241-351<br>
            Лабораторная работа №3
        </div>
    </header>

    <main>
        <div class="content-wrapper">
            <h2>Калькулятор нажатий</h2>
            
            <!-- Окно результата -->
            <div class="result-screen"><?= htmlspecialchars($store) ?></div>
            
            <!-- Панель с кнопками -->
            <div class="button-panel">
                <!-- Первый ряд: 1 2 3 -->
                <div class="button-row">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                        <a href="?key=<?= $i ?>&store=<?= urlencode($store) ?>&clicks=<?= $clicks ?>" 
                           class="btn"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
                <!-- Второй ряд: 4 5 6 -->
                <div class="button-row">
                    <?php for ($i = 4; $i <= 6; $i++): ?>
                        <a href="?key=<?= $i ?>&store=<?= urlencode($store) ?>&clicks=<?= $clicks ?>" 
                           class="btn"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
                <!-- Третий ряд: 7 8 9 -->
                <div class="button-row">
                    <?php for ($i = 7; $i <= 9; $i++): ?>
                        <a href="?key=<?= $i ?>&store=<?= urlencode($store) ?>&clicks=<?= $clicks ?>" 
                           class="btn"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
                <!-- Четвёртый ряд: СБРОС 0 СБРОС (по центру) -->
                <div class="button-row">
                    <a href="?key=reset&store=<?= urlencode($store) ?>&clicks=<?= $clicks ?>" 
                       class="btn reset-btn">СБРОС</a>
                    <a href="?key=0&store=<?= urlencode($store) ?>&clicks=<?= $clicks ?>" 
                       class="btn">0</a>
                    <a href="?key=reset&store=<?= urlencode($store) ?>&clicks=<?= $clicks ?>" 
                       class="btn reset-btn">СБРОС</a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        Общее число нажатий: <?= $clicks ?> | Титкин Степан, 241-351
    </footer>
</body>
</html>