<?php
require '../../app/database/connect.php'; // Подключаем файл с настройками базы данных
include "../../path.php";
include "../../app/controllers/posts.php";

// Функция для получения текущего пользователя
function getCurrentUser() {
    // Проверяем, установлен ли идентификатор пользователя в сессии
    if(isset($_SESSION['id'])) {
        global $pdo; // Используем глобальную переменную $pdo

        // Подготовленный запрос для получения информации о текущем пользователе
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $_SESSION['id'], PDO::PARAM_INT);
        $stmt->execute();

        // Получаем информацию о текущем пользователе
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        // Если пользователь не аутентифицирован, возвращаем пустой массив
        return array();
    }
}

// Получаем текущего пользователя
$current_user = getCurrentUser();

// Проверяем, аутентифицирован ли пользователь
if (empty($current_user)) {
    // Если пользователь не аутентифицирован, выводим сообщение и завершаем выполнение скрипта
    echo "Для доступа к этой странице необходима аутентификация.";
    exit();
}

// Если форма была отправлена
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    // Получаем значение глюкозы из формы и преобразуем его в тип float
    $glucose_value = isset($_POST['znachenie']) ? floatval($_POST['znachenie']) : null;

    // Проверяем, чтобы значение глюкозы было не пустым и неотрицательным
    if ($glucose_value !== null && $glucose_value >= 0) {
        try {
            // Подготавливаем запрос для вставки данных в таблицу glukoza
            $sql = "INSERT INTO glukoza (znachenie, status, user_id) VALUES (:znachenie, 1, :user_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':znachenie', $glucose_value, PDO::PARAM_STR); // Используем PARAM_STR, так как PDO не имеет параметра для float
            $stmt->bindParam(':user_id', $current_user['id'], PDO::PARAM_INT);

            // Выполняем запрос
            $stmt->execute();

            // Перенаправляем пользователя на ту же страницу для предотвращения повторной отправки формы
            header("Location: {$_SERVER['REQUEST_URI']}");
            exit();
        } catch (PDOException $e) {
            // В случае ошибки выводим сообщение
            echo "Ошибка при добавлении данных: " . $e->getMessage();
        }
    } else {
        // Выводим сообщение, если значение глюкозы некорректно
        echo "Некорректное значение глюкозы";
    }
}

// Выбираем все значения глюкозы для текущего пользователя из базы данных
$sql = "SELECT * FROM glukoza WHERE user_id = :user_id ORDER BY data DESC";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':user_id', $current_user['id'], PDO::PARAM_INT);
$stmt->execute();
$glucose_entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="ru">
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

<?php include("../../app/include/header.php"); ?>

<div class="container">
    <?php include "../../app/include/sidebar-cabinet.php"; ?>

    <div class="posts col-9">
        <div class="button row">
            <h1>Уровни глюкозы</h1>

            <!-- Форма для ввода значения глюкозы -->
            <form action="" method="post">
                <label for="znachenie">Введите значение глюкозы:</label><br>
                <input type="text" id="znachenie" name="znachenie" required><br>
                <button type="submit" name="submit" class="mt-2">Отправить</button>
            </form>

            <!-- Таблица для отображения значений глюкозы -->
            <h2>Значения глюкозы:</h2>
            <table class="table">
                <thead>
                <tr>
                    <th>Значение глюкозы</th>
                    <th>Дата и время</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($glucose_entries as $glucose): ?>
                    <tr>
                        <td><?= $glucose['znachenie'] ?> ммоль/л</td>
                        <td><?= $glucose['data'] ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>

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
<?php include("../../app/include/footer.php"); ?>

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