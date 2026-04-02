<header class="container-fluid">
    <div class="container">
        <div class="row">
            <div class="col-4">
                <h1>
                    <a href="<?php echo BASE_URL ?>">Dr.Blood</a>

                </h1>

            </div>
            <nav class="col-8">
                <ul>
                    <li><a href="<?php echo BASE_URL ?>">Главная</a> </li>
                    <li><a href="<?php echo BASE_URL . 'about.php'?>">О нас</a> </li>
                    <li><a href="#">Услуги</a> </li>
                    <button id="theme-toggle" style=" color: #ebefef; background-color: rgb(0,124,124); font-size: 20px; border: 0px solid #007bff; height: 70px ">Сменить тему</button>

                    <li>
                        <?php if (isset($_SESSION['id'])): ?>
                            <a href="user/calendar/index.php">
                                <i class="fa fa-user"></i>
                                <?php echo $_SESSION['login']; ?>
                            </a>
                            <ul>
                                <?php if ($_SESSION['admin']): ?>
                                    <li><a href="admin\posts\index.php">Админ панель</a> </li>
                                <?php endif; ?>
                                <li><a href="<?php echo BASE_URL . "logout.php"; ?>">Выход</a> </li>
                            </ul>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL . "log.php"; ?>">
                                <i class="fa fa-user"></i>
                                Войти
                            </a>
                            <ul>
                                <li><a href="<?php echo BASE_URL . "reg.php"; ?>">Регистрация</a> </li>
                            </ul>
                        <?php endif; ?>

                    </li>
                </ul>
            </nav>
            <!-- Вот здесь добавляем кнопку -->
            <!-- Конец добавления кнопки -->
        </div>
    </div>
</header>

<!-- Добавляем скрипт для переключения темы -->
<script>
    const themeToggle = document.getElementById('theme-toggle');
    const html = document.querySelector('html');

    themeToggle.addEventListener('click', () => {
        html.classList.toggle('dark-mode');
    });

</script>

<!-- Конец скрипта -->