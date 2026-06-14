<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Титкин Степан, 241-351, ЛР №7</title>
    <link rel="stylesheet" href="styles.css">
    <script>
    function setHTML(element, txt) {
        if (element.innerHTML) {
            element.innerHTML = txt;
        } else {
            var range = document.createRange();
            range.selectNodeContents(element);
            range.deleteContents();
            var fragment = range.createContextualFragment(txt);
            element.appendChild(fragment);
        }
    }
    
    function addElement() {
        var t = document.getElementById('elements');
        var index = t.rows.length;
        var row = t.insertRow(index);
        
        var cellNum = row.insertCell(0);
        cellNum.className = 'element_num';
        setHTML(cellNum, (index + 1) + '.');
        
        var cellInput = row.insertCell(1);
        cellInput.className = 'element_input';
        var inputName = 'element' + index;
        var inputHtml = '<input type="text" name="' + inputName + '" placeholder="Введите число">';
        setHTML(cellInput, inputHtml);
        
        document.getElementById('arrLength').value = t.rows.length;
    }
    </script>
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
            <h2>Ввод массива для сортировки</h2>
            
            <form action="sort.php" method="post" target="_blank">
                <div class="array-input-section">
                    <h3>Элементы массива:</h3>
                    
                    <table id="elements" class="elements-table">
                        <tr>
                            <td class="element_num">1.</td>
                            <td class="element_input">
                                <input type="text" name="element0" placeholder="Введите число">
                            </td>
                        </tr>
                    </table>
                    
                    <input type="hidden" id="arrLength" name="arrLength" value="1">
                </div>
                
                <div class="algorithm-section">
                    <h3>Выберите алгоритм сортировки:</h3>
                    <select name="algorithm" class="algorithm-select">
                        <option value="selection">Сортировка выбором</option>
                        <option value="bubble">Пузырьковый алгоритм</option>
                        <option value="shaker">Шейкерная сортировка</option>
                        <option value="shell">Алгоритм Шелла</option>
                        <option value="gnome">Алгоритм садового гнома</option>
                        <option value="quick">Быстрая сортировка</option>
                        <option value="php">Встроенная функция PHP</option>
                    </select>
                </div>
                
                <div class="button-group">
                    <button type="button" onclick="addElement()" class="btn add-btn">
                        Добавить еще один элемент
                    </button>
                    <button type="submit" class="btn sort-btn">
                        Сортировать массив
                    </button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        Титкин Степан, 241-351 | Лабораторная работа №7
    </footer>
</body>
</html>