<?php

date_default_timezone_set('Europe/Moscow'); 
$page_title = "Титкин Степан - группа 241-351";
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<div class="header">
    <h1>Путешествия по России</h1>
    <div class="nav-menu">
        <?php

        $current_page = 'page2';
        
        $link = 'index.php';
        $name = 'Главная';
        $is_selected = ($current_page == 'index');
        ?>
        <a href="<?php echo $link; ?>"<?php
        if($is_selected) echo ' class="selected_menu"';
        echo '>' . $name . '</a>';
        
        $link = 'page2.php';
        $name = 'Золотое кольцо';
        $is_selected = ($current_page == 'page2');
        ?>
        <a href="<?php echo $link; ?>"<?php
        if($is_selected) echo ' class="selected_menu"';
        echo '>' . $name . '</a>';
        
        $link = 'page3.php';
        $name = 'Природные чудеса';
        $is_selected = ($current_page == 'page3');
        ?>
        <a href="<?php echo $link; ?>"<?php
        if($is_selected) echo ' class="selected_menu"';
        echo '>' . $name . '</a>';
        ?>
    </div>
</div>


<div class="content">
    <h1>Золотое кольцо России</h1>
    
    <h2>Что такое Золотое кольцо?</h2>
    <p>Золотое кольцо России — это туристический маршрут, проходящий по древним городам Северо-Восточной Руси. В этих городах сохранились уникальные памятники русской истории и культуры: древние кремли, монастыри, храмы и терема. Маршрут получил свое название благодаря тому, что города расположены кольцом вокруг Москвы.</p>
    
    <p>Путешествие по Золотому кольцу — это возможность прикоснуться к истокам русской культуры, увидеть шедевры древнерусского зодчества и насладиться красотой русской природы.</p>
    
    <h2>Основные города Золотого кольца</h2>
    
  
    <table>
        <?php
  
        echo '<tr>';
        echo '<th>Город</th>';
        echo '<th>Год основания</th>';
        echo '<th>Главная достопримечательность</th>';
        echo '</tr>';
        
  
        ?>
        <tr>
            <td><?php echo 'Сергиев Посад'; ?></td>
            <td><?php echo '1337 год'; ?></td>
            <td><?php echo 'Троице-Сергиева Лавра'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Переславль-Залесский'; ?></td>
            <td><?php echo '1152 год'; ?></td>
            <td><?php echo 'Плещеево озеро и Синий камень'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Ростов Великий'; ?></td>
            <td><?php echo '862 год'; ?></td>
            <td><?php echo 'Ростовский кремль'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Ярославль'; ?></td>
            <td><?php echo '1010 год'; ?></td>
            <td><?php echo 'Церковь Ильи Пророка'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Суздаль'; ?></td>
            <td><?php echo '1024 год'; ?></td>
            <td><?php echo 'Суздальский кремль'; ?></td>
        </tr>
    </table>
    
    <h2>Фотография города</h2>
    
    <?php

    echo '<img src="fotos/foto' . (date('s') % 2 + 1) . '_2.jpg" alt="Город Золотого кольца" class="content-img">';
    ?>
    
    <p><em>* Фотография города меняется при обновлении страницы в зависимости от четности секунды.</em></p>
    
    <h2>Советы путешественникам</h2>
    <ul>
        <li>Лучшее время для посещения — с мая по сентябрь</li>
        <li>Обязательно попробуйте местную кухню: суздальскую медовуху и ростовские щи</li>
        <li>Возьмите с собой удобную обувь — много пеших прогулок</li>
        <li>Планируйте маршрут минимум на 5-7 дней, чтобы посмотреть все города</li>
    </ul>
</div>


<div class="footer">
    <?php
    echo 'Сформировано ' . date('d.m.Y') . ' в ' . date('H:i:s');
    ?>
</div>

</body>
</html>