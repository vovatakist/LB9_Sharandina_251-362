<?php
$x = -5;             
$encounting = 35;    
$step = 1;           
$min_value = -500;   
$max_value = 500;    
$type = 'E';         

switch ($type) {
    case 'A':
        $layout_name = 'Тип A - Простая верстка текстом';
        break;
    case 'B':
        $layout_name = 'Тип B - Маркированный список';
        break;
    case 'C':
        $layout_name = 'Тип C - Нумерованный список';
        break;
    case 'D':
        $layout_name = 'Тип D - Табличная верстка';
        break;
    case 'E':
        $layout_name = 'Тип E - Блочная верстка';
        break;
    default:
        $layout_name = 'Неизвестный тип верстки';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Шарандина Полина Алексеевна | Группа 251-362 | Лабораторная работа 9 | Вариант 10</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>
    <img src="logo.png" alt="Логотип университета">
    <div class="header-info">
        <h1>Лабораторная работа № 9. Вариант № 10</h1>
        <p>Выполнила: Шарандина Полина Алексеевна, группа 251-362</p>
    </div>
</header>

<main>
<?php
switch ($type) {
    case 'B':
        echo "<ul>\n";
        break;
    case 'C':
        echo "<ol>\n";
        break;
    case 'D':
        echo "<table>\n<tr><th>№</th><th>Аргумент (x)</th><th>Значение функции f(x)</th></tr>\n";
        break;
    case 'E':
        echo "<div class=\"block-container\">\n";
        break;
}

$sum = 0;
$valid_count = 0;
$min_f = null;
$max_f = null;

for ($i = 0; $i < $encounting; $i++, $x += $step) {


    if ($x <= 10) {
        if ($x == 0) {
            $f = 'error'; 
        } else {
            $f = (3 / $x) + ($x / 3) - 5;
        }
    } elseif ($x < 20) {
        $f = ($x - 7) * ($x / 8);
    } else {
        $f = 3 * $x + 2;
    }
    if ($f !== 'error') {
        $f = round($f, 3);

        if ($f >= $max_value || $f <= $min_value) {
            break;
        }

        $sum += $f;
        $valid_count++;
        if ($min_f === null || $f < $min_f) {
            $min_f = $f;
        }
        if ($max_f === null || $f > $max_f) {
            $max_f = $f;
        }
    }

    switch ($type) {
        case 'A':
            if ($i > 0) {
                echo "<br>\n";
            }
            echo 'f(' . $x . ')=' . $f;
            break;

        case 'B':
        case 'C':
            echo '<li>f(' . $x . ')=' . $f . "</li>\n";
            break;

        case 'D':
            $row_num = $i + 1;
            echo '<tr><td>' . $row_num . '</td><td>' . $x . '</td><td>' . $f . "</td></tr>\n";
            break;

        case 'E':
            echo '<div class="block-item">f(' . $x . ')=' . $f . "</div>\n";
            break;
    }
}

switch ($type) {
    case 'B':
        echo "</ul>\n";
        break;
    case 'C':
        echo "</ol>\n";
        break;
    case 'D':
        echo "</table>\n";
        break;
    case 'E':
        echo "</div>\n";
        break;
}

echo '<div class="stats">';
if ($valid_count > 0) {
    $avg = round($sum / $valid_count, 3);
    echo '<p>Макс значение функции: ' . $max_f . '</p>';
    echo '<p>Мин значение функции: ' . $min_f . '</p>';
    echo '<p>Сумма всех значений функции: ' . round($sum, 3) . '</p>';
    echo '<p>Сред арифметическое: ' . $avg . '</p>';
} else {
    echo '<p>Нет корректных числовых значений функции для расчета статистики.</p>';
}
echo '</div>';
?>
</main>

<footer>
    <p><?php echo $layout_name; ?></p>
</footer>

</body>
</html>
