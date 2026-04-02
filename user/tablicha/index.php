<?php
include "../../path.php";
include "../../app/controllers/posts.php";
?>
<!doctype html>
<lang="ru">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css"
          integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">

    <!-- Custom Styling -->
    <link rel="stylesheet" href="../../assets/css/user.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Dr.Blood</title>
</head>
<body>
<div>

<?php include("../../app/include/header.php"); ?>

</div>

<div>
<div class="container">
        <div class="row">
            <div class="sidebar col-md-3">
                <ul>
                    <li>
                        <a href="<?php echo BASE_URL . "user/calendar/index.php";?>">Календарь</a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL . "user/grafik/index.php";?>">График</a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL . "user/napominanie/index.php";?>">Напоминания</a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL . "user/tablicha/index.php";?>">Таблица норм сахара</a>
                    </li>
                </ul>
            </div>


            <div class="table-container">
                    <h4 class="text-center">ОБРАТИТЕ ВНИМАНИЕ! норма указана в ммоль/л.</h4>
                    <h2 class="text-center">Норма глюкозы в крови (мужчины)</h2>
                        <table>
                            <tr>
                                <th>Возраст</th>
                                <th>Ниже нормы</th>
                                <th>Низкий</th>
                                <th>Нормальный</th>
                                <th>Высокий</th>
                                <th>Выше нормы</th>
                            </tr>
                            <tr>
                                <td>до 6 месяцев</td>
                                <td>Ниже 3.9</td>
                                <td>3.9 - 4.5</td>
                                <td>4.5 - 5.1</td>
                                <td>5.1 - 5.8</td>
                                <td>Выше 5.8</td>
                            </tr>
                            <tr>
                                <td>от 6 до 6 лет</td>
                                <td>Ниже 4.4</td>
                                <td>4.4 - 4.9</td>
                                <td>4.9 - 5.5</td>
                                <td>5.5 - 6.1</td>
                                <td>Выше 6.1</td>
                            </tr>
                            <tr>
                                <td>от 6 до 16 лет</td>
                                <td>Ниже 3.9</td>
                                <td>3.9 - 4.4</td>
                                <td>4.4 - 5.0</td>
                                <td>5.0 - 5.6</td>
                                <td>Выше 5.6</td>
                            </tr>
                            <tr>
                                <td>от 15 до 20 лет</td>
                                <td>Ниже 3.9</td>
                                <td>3.9 - 4.4</td>
                                <td>4.4 - 5.0</td>
                                <td>5.0 - 5.6</td>
                                <td>Выше 5.6</td>
                            </tr>
                            <tr>
                                <td>От 20 до 60 лет</td>
                                <td>Ниже 3.9</td>
                                <td>3.9 - 4.4</td>
                                <td>4.4 - 5.0</td>
                                <td>5.0 - 5.6</td>
                                <td>Выше 5.6</td>
                            </tr>
                            <tr>
                                <td>Старше 60 лет</td>
                                <td>Ниже 3.9</td>
                                <td>3.9 - 4.8</td>
                                <td>4.8 - 5.7</td>
                                <td>5.7 - 6.7</td>
                                <td>Выше 6.7</td>
                            </tr>
                        </table>



                    <h2 class="text-center"> Норма глюкозы в крови (женщины)</h2>
                    <table>
                        <tr>
                            <th>Возраст</th>
                            <th>Ниже нормы</th>
                            <th>Низкий</th>
                            <th>Нормальный</th>
                            <th>Высокий</th>
                            <th>Выше нормы</th>
                        </tr>
                        <tr>
                            <td>до 6 месяцев</td>
                            <td>Ниже 3.9</td>
                            <td>3.9 - 4.4</td>
                            <td>4.4 - 5.0</td>
                            <td>5.0 - 5.6</td>
                            <td>Выше 5.6</td>
                        </tr>
                        <tr>
                            <td>от 6 до 6 лет</td>
                            <td>Ниже 4.4</td>
                            <td>4.4 - 4.8</td>
                            <td>4.8 - 5.2</td>
                            <td>5.2 - 5.6</td>
                            <td>Выше 5.6</td>
                        </tr>
                        <tr>
                            <td>от 6 до 16 лет</td>
                            <td>Ниже 3.9</td>
                            <td>3.9 - 4.5</td>
                            <td>4.5 - 5.1</td>
                            <td>5.1 - 5.8</td>
                            <td>Выше 5.8</td>
                        </tr>
                        <tr>
                            <td>от 15 до 20 лет</td>
                            <td>Ниже 3.9</td>
                            <td>3.9 - 4.5</td>
                            <td>4.5 - 5.1</td>
                            <td>5.1 - 5.8</td>
                            <td>Выше 5.8</td>
                        </tr>
                        <tr>
                            <td>От 20 до 60 лет</td>
                            <td>Ниже 3.9</td>
                            <td>3.9 - 4.4</td>
                            <td>4.4 - 5.0</td>
                            <td>5.0 - 5.6</td>
                            <td>Выше 5.6</td>
                        </tr>
                        <tr>
                            <td>Старше 60 лет</td>
                            <td>Ниже 3.9</td>
                            <td>3.9 - 5.0</td>
                            <td>5.0 - 6.1</td>
                            <td>6.1 - 7.2</td>
                            <td>Выше 7.2</td>
                        </tr>
                    </table>
                <h4 class="text-center">Если ваш аппарат показывает измерения в мг/дл, восспользуйтесь калькулятором снизу.</h4>
            </div>
        </div>
    <div class="col-md-9">
        <div class="container-calculator">
            <h1>Калькулятор для перевода уровня глюкозы</h1>
            <label for="glucoseLevel">Введите уровень глюкозы (мг/дл):</label>
            <input type="number" id="glucoseLevel" min="0" step="any">
            <button onclick="convertGlucose()">Перевести</button>
            <p id="result"></p>

            <script>
                function convertGlucose() {
                    // Получаем значение уровня глюкозы из поля ввода
                    var glucoseLevelMg = parseFloat(document.getElementById('glucoseLevel').value);

                    // Проверяем, что значение не пустое и больше 0
                    if (!isNaN(glucoseLevelMg) && glucoseLevelMg > 0) {
                        // Переводим уровень глюкозы из мг/дл в ммоль/л, деля на 18
                        var glucoseLevelMmol = glucoseLevelMg / 18;
                        // Отображаем результат
                        document.getElementById('result').textContent = "Уровень глюкозы: " + glucoseLevelMg + " мг/дл эквивалентен " + glucoseLevelMmol.toFixed(2) + " ммоль/л.";
                    } else {
                        // Выводим сообщение об ошибке, если значение некорректное
                        document.getElementById('result').textContent = "Пожалуйста, введите корректное значение уровня глюкозы (больше 0).";
                    }
                }
            </script>
        </div>
    </div>
</div>

</div>
<!-- footer -->
<?php include("../../app/include/footer.php"); ?>
<!-- // footer -->


<!-- Optional JavaScript; choose one of the two! -->

<!-- Option 1: Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

<!-- Option 2: Separate Popper and Bootstrap JS -->
<!--
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous"></script>
-->
</body>
</html>