<?php
// ГЛАВНАЯ СТРАНИЦА (index.php)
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

        $current_page = 'index'; 
        $link = 'index.php';
        $name = 'Главная';
        $is_selected = ($current_page == 'index');
        ?>
        
        <a href="<?php echo $link; ?>"<?php
        
        
        if($is_selected) {
            echo ' class="selected_menu"';
        }
        echo '>' . $name . '</a>';
        
 
        $link = 'page2.php';
        $name = 'Золотое кольцо';
        $is_selected = ($current_page == 'page2');
        ?>
        <a href="<?php echo $link; ?>"<?php
        if($is_selected) {
            echo ' class="selected_menu"';
        }
        echo '>' . $name . '</a>';
        

        $link = 'page3.php';
        $name = 'Природные чудеса';
        $is_selected = ($current_page == 'page3');
        ?>
        <a href="<?php echo $link; ?>"<?php
        if($is_selected) {
            echo ' class="selected_menu"';
        }
        echo '>' . $name . '</a>';
        ?>
    </div>
</div>


<div class="content">
    <h1>Добро пожаловать в мир путешествий по России!</h1>
    
    <h2>Почему стоит путешествовать по России?</h2>
    <p>Россия — самая большая страна в мире, простирающаяся от Балтийского моря до Тихого океана. Здесь можно увидеть всё: от песчаных пляжей до вечной мерзлоты, от древних кремлей до современных мегаполисов. Путешествия по России — это уникальная возможность познакомиться с богатейшей культурой, историей и природой, не выезжая за пределы страны.</p>
    
    <p>В нашей стране насчитывается более 1000 городов, 30 национальных парков и 100 заповедников. Каждый регион имеет свои уникальные традиции, кухню и достопримечательности. Откройте для себя неизведанные уголки России!</p>
    
    <h2>Популярные направления</h2>
    

    <table>
        <?php

        echo '<tr>';
        echo '<th>Направление</th>';
        echo '<th>Регион</th>';
        echo '<th>Главная достопримечательность</th>';
        echo '</tr>';
        

        ?>
        <tr>
            <td><?php echo 'Байкал'; ?></td>
            <td><?php echo 'Иркутская область / Бурятия'; ?></td>
            <td><?php echo 'Озеро Байкал - самое глубокое озеро в мире'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Камчатка'; ?></td>
            <td><?php echo 'Камчатский край'; ?></td>
            <td><?php echo 'Долина гейзеров и вулканы'; ?></td>
        </tr>
        <tr>
            <td><?php echo 'Алтай'; ?></td>
            <td><?php echo 'Республика Алтай'; ?></td>
            <td><?php echo 'Гора Белуха и Телецкое озеро'; ?></td>
        </tr>
    </table>
    
    <h2>Фотография дня</h2>
    
    <?php
    
    

    echo '<img src="fotos/foto' . (date('s') % 2 + 1) . '.jpg" alt="Меняющаяся фотография" class="content-img">';
    ?>
    
    <p><em>* Фотография меняется автоматически в зависимости от четности текущей секунды. Обновите страницу, чтобы увидеть смену фото.</em></p>
    
    <h2>Интересные факты о России</h2>
    <ul>
        <li>Россия омывается 12 морями и 3 океанами</li>
        <li>В России находится самый глубокий метрополитен в мире (Санкт-Петербург)</li>
        <li>Транссибирская магистраль — самая длинная железная дорога в мире (9288 км)</li>
        <li>В России 11 часовых поясов</li>
    </ul>
</div>


<div class="footer">
    <?php

    echo 'Сформировано ' . date('d.m.Y') . ' в ' . date('H:i:s');
    ?>
</div>

</body>
</html>