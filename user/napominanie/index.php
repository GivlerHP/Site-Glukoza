<?php
include "../../path.php";
include "../../app/controllers/posts.php";
?>
<!doctype html>
<html lang="en">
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
<div>

<?php include("../../app/include/header.php"); ?>

<div class="container">
    <?php include "../../app/include/sidebar-cabinet.php"; ?>

    <div class="posts col-9">

        <div class="row title-table">
            <h1>Уведомления по умолчанию</h1>
            <form id="alarmForm">
                <label for="breakfastTime">Время завтрака:</label>
                <input type="time" id="breakfastTime" name="breakfastTime" value="07:00"><br>

                <label for="firstSugarCheckTime">Первый контроль уровня сахара в крови:</label>
                <input type="time" id="firstSugarCheckTime" name="firstSugarCheckTime" value="09:00"><br>

                <label for="lunchTime">Время обеда:</label>
                <input type="time" id="lunchTime" name="lunchTime" value="12:00"><br>

                <label for="secondSugarCheckTime">Повторная проверка уровня сахара в крови:</label>
                <input type="time" id="secondSugarCheckTime" name="secondSugarCheckTime" value="14:00"><br>

                <label for="dinnerTime">Время ужина:</label>
                <input type="time" id="dinnerTime" name="dinnerTime" value="18:00"><br>

                <label for="thirdSugarCheckTime">Третья проверка уровня сахара в крови:</label>
                <input type="time" id="thirdSugarCheckTime" name="thirdSugarCheckTime" value="20:00"><br>
            </form>

            <h1>Установка собственного уведомления</h1>
            <form id="customAlarmForm">
                <label for="customAlarmTime">Установка времени срабатывания будильника:</label>
                <input type="time" id="customAlarmTime" name="customAlarmTime">
                <button type="submit" class="mt-2">Установка пользовательского будильника</button>
            </form>

            <!-- Добавим кнопку включения/выключения звука -->
            <button id="muteButton" style="display: none;" class="mt-2 btn btn-sm btn-outline-dark">Выключить звук</button>

            <audio id="alarmSound" src="../../assets/audio/uvedomlenie.mp3" preload="auto"></audio>
            <audio id="customAlarmSound" src="../../assets/audio/uvedomlenie.mp3" preload="auto"></audio>
            <audio id="breakfastAlarmSound" src="../../assets/audio/uvedomlenie.mp3" preload="auto"></audio>
            <audio id="firstSugarCheckAlarmSound" src="../../assets/audio/uvedomlenie.mp3" preload="auto"></audio>
            <audio id="lunchAlarmSound" src="../../assets/audio/uvedomlenie.mp3" preload="auto"></audio>
            <audio id="secondSugarCheckAlarmSound" src="../../assets/audio/uvedomlenie.mp3" preload="auto"></audio>
            <audio id="dinnerAlarmSound" src="../../assets/audio/uvedomlenie.mp3" preload="auto"></audio>
            <audio id="thirdSugarCheckAlarmSound" src="../../assets/audio/uvedomlenie.mp3" preload="auto"></audio>
            <div><h3>Для получения звукового уведомления, советуем оставить вкладку открытой.</h3></div>
        </div>

    </div>
</div>
</div>


<!-- footer -->
<?php include("../../app/include/footer.php"); ?>
<!-- // footer -->


<!-- Optional JavaScript; choose one of the two! -->

<!-- Option 1: Bootstrap Bundle with Popper -->
<script>
    var currentAlarmSound; // Переменная для хранения текущего звукового элемента

    function setAllAlarms() {
        setAlarm(document.getElementById('breakfastTime').value, 'Пора завтракать!', 'breakfastAlarmSound');
        setAlarm(document.getElementById('firstSugarCheckTime').value, 'Пора делать первую проверку сахара в крови!', 'firstSugarCheckAlarmSound');
        setAlarm(document.getElementById('lunchTime').value, 'Пора обедать!', 'lunchAlarmSound');
        setAlarm(document.getElementById('secondSugarCheckTime').value, 'Пора делать вторую проверку сахара в крови!', 'secondSugarCheckAlarmSound');
        setAlarm(document.getElementById('dinnerTime').value, 'Пора ужинать!', 'dinnerAlarmSound');
        setAlarm(document.getElementById('thirdSugarCheckTime').value, 'Пора делать третью проверку сахара в крови!', 'thirdSugarCheckAlarmSound');
    }

    // Функция для установки стандартного будильника
    function setAlarm(alarmTime, message, audioId) {
        var currentTime = new Date();
        var alarmDateTime = new Date(currentTime.toDateString() + ' ' + alarmTime);

        var timeDifference = alarmDateTime.getTime() - currentTime.getTime();

        if (timeDifference < 0) {
            // Если время уже прошло сегодня, установите будильник на следующий день
            alarmDateTime.setDate(alarmDateTime.getDate() + 1);
            timeDifference = alarmDateTime.getTime() - currentTime.getTime();
        }

        setTimeout(function() {
            currentAlarmSound = document.getElementById(audioId);
            currentAlarmSound.play();
            document.getElementById('muteButton').style.display = 'block'; // Показываем кнопку выключения звука
        }, timeDifference);

        // Показываем сообщение после подтверждения
        setTimeout(function() {
            alert(message);
        }, timeDifference + 1000); // Задержка 1 секунда после начала воспроизведения звука
    }

    // Функция для установки пользовательского будильника
    document.getElementById('customAlarmForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var customAlarmTime = document.getElementById('customAlarmTime').value;
        setCustomAlarm(customAlarmTime);
    });

    // Функция для установки пользовательского будильника
    function setCustomAlarm(customAlarmTime) {
        var message = prompt('Введите сообщение для пользовательского будильника:');
        setAlarm(customAlarmTime, message, 'customAlarmSound');
    }

    // Функция для выключения звука
    document.getElementById('muteButton').addEventListener('click', function() {
        if (currentAlarmSound) {
            currentAlarmSound.pause(); // Приостанавливаем воспроизведение звука
        }
        document.getElementById('muteButton').style.display = 'none'; // Скрываем кнопку
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

<!-- Option 2: Separate Popper and Bootstrap JS -->
<!--
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous"></script>
-->
</body>
</html>