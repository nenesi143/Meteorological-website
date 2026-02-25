<?php
    $jsondata = file_get_contents('weather_data.json');
    $weatherdata = json_decode($jsondata, true);

    if (isset($_GET['delete'])) {
        $index = $_GET['delete'];   

        if (isset($weatherdata[$index])) {
            unset($weatherdata[$index]);

            $weatherdata = array_values($weatherdata);
            file_put_contents('weather_data.json', json_encode($weatherdata, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        }

        header("Location: index.php");
        exit;
    }
    if (!empty($_POST)) {
        
        $newdata = [
            'day' => $_POST['day'],
            'temp' => $_POST['temp'],
            'condition' => $_POST['condition']
        ];

        $weatherdata[] = $newdata;
        file_put_contents('weather_data.json', json_encode($weatherdata, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        header("Location: index.php");
        exit;
    }
?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <title>Meteo | Погода</title>
        <link rel="icon" type="image/png" href="favicon.png">
        <link rel="stylesheet" href="style.css">

    </head>
    <body>

        <p id="greetings">Погода в городе Калуга только на нашем сайте! 🌤️</p>

        <table class="table">
            <tr>
                <th>День недели</th>
                <th>Температура</th>
                <th>Состояние</th>
                <th></th>
            </tr>

            <?php
            foreach ($weatherdata as $key =>$item){
                echo "<tr>";
                echo "<td>". $item['day'] . "</td>";
                echo "<td>". $item['temp']. "</td>";
                echo "<td>". $item['condition']. "</td>";
                echo "<td><a class='link' href='index.php?delete=$key'> Удалить</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
    
        <h2 class="text">Отправьте свои данные нам в редакцию! 📩</h2>
        <form action="index.php" method="POST">
            <p class="text">Введите день недели <input type="text" name="day" /></p>
            <p class="text">Введите температуру <input type="text" name="temp" /></p>
            <p class="text">Введите состояние погоды <input type="text" name="condition" /></p>
            <input type="submit" value="Отправить">
        </form>
    </body>

</html>