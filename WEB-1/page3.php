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

        $current_page = 'page3';
        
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
    <h1>Природные чудеса России</h1>
    
    <h2>Богатство природы нашей страны</h2>
    <p>Россия — страна удивительных природных контрастов. Здесь можно увидеть действующие вулканы Камчатки, ледники Алтая, песчаные дюны Куршской косы и глубокие озера Карелии. Многие природные объекты России включены в список Всемирного наследия ЮНЕСКО.</p>
    
    <p>Природа России настолько разнообразна, что каждый путешественник найдет здесь что-то по душе: от спокойного созерцания горных пейзажей до экстремальных походов в тайгу.</p>
    
    <h2>Самые впечатляющие природные объекты</h2>
    

    <table>
        <?php

        echo '<tr>';
        echo '<th>Природный объект</th>';
        echo '<th>Расположение</th>';
        echo '<th>Особенность</th>';
        echo '</tr>';
        

        ?>
        <tr>
            <td><?php echo 'Долина гейзеров'; ?></td>
            <td><?php echo 'Камчатка'; ?></td>
            <td><?php echo 'Одно из крупнейших гейзерных полей мира'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Озеро Байкал'; ?></td>
            <td><?php echo 'Сибирь'; ?></td>
            <td><?php echo 'Самое глубокое озеро в мире (1642 м)'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Столбы выветривания'; ?></td>
            <td><?php echo 'Республика Коми'; ?></td>
            <td><?php echo '7 каменных гигантов высотой до 42 м'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Эльбрус'; ?></td>
            <td><?php echo 'Кавказ'; ?></td>
            <td><?php echo 'Высшая точка России (5642 м)'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Куршская коса'; ?></td>
            <td><?php echo 'Калининградская область'; ?></td>
            <td><?php echo 'Песчаные дюны и "Танцующий лес"'; ?></td>
        </tr>
    </table>
    
    <h2>Фотография природного чуда</h2>
    
    <?php

    echo '<img src="fotos/foto' . (date('s') % 2 + 1) . '_3.jpg" alt="Природное чудо России" class="content-img">';
    ?>
    
    <p><em>* Фотография меняется при обновлении страницы в зависимости от четности секунды.</em></p>
    
    <h2>Советы для путешествий по природным местам</h2>
    <ul>
        <li>Всегда проверяйте прогноз погоды перед поездкой</li>
        <li>Берите с собой теплую одежду даже летом (в горах холодно)</li>
        <li>Для посещения заповедников часто требуется специальное разрешение</li>
        <li>Не оставляйте мусор и соблюдайте правила пожарной безопасности</li>
    </ul>
</div>


<div class="footer">
    <?php
    echo 'Сформировано ' . date('d.m.Y') . ' в ' . date('H:i:s');
    ?>
</div>

</body>
</html>