<?php
class hat_foot{
    function had(){
        echo '<div class="main">
<header>
    <div class="container">
        <div class="logo">
            <img src="../pictures/Logo.jpg" alt="Логотип">
        </div>
        <div class="enter">
            <a href="../admin/index.php">Админка</a>
        </div>
        <div class="menu">
            <ul>
                <li><a href="../index.php">ГЛАВНАЯ</a></li>
                <li><a href="../search.php">ПОИСК</a></li>
                <li><a href="../contacts.php">КОНТАКТЫ</a></li>
            </ul>
        </div>

    </div>
</header>';
    }

    function foot(){
        echo '
<br><br><br><br><br><br>
<footer>
    <div class="red-bar"></div>
    <div class="container3">
        <div class="info">
            <h3>Кинотеатр "Мираж-кино"</h3>
            <p>Адрес: ул. Песочная, 4</p>
            <p>Телефон: +7 (945) 634-12-94</p>
            <p>Email: mirage@kino.ru</p>
        </div>
    </div>
    <div class="copy">
        <p>© 2023 Кинотеатр "Мираж-кино". Все права защищены. Разработан в качестве курсового проекта.</p>
    </div>
</footer>
</div>';
    }
}
?>