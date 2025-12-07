<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мираж-кино</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa&display=swap" rel="stylesheet">
</head>
<body>
<?php
    require_once("classes/class_hat_foot.php");
    require_once("classes/class_baza.php");
    $had = new hat_foot();
    $had->had();
?>
<div style="text-align: center">
<h1>Контакты</h1>
    <br>
    <p>Если вы хотите уточить какие-либо вопросы или записаться на сеанс, то просим вас позвонить по номеру <b>+7 (945) 634-12-94</b></p>
    <p>Мы находимся по адресу <b>ул. Песочная, 4</b></p>
    <p>Для связи с администрацией вы можете написать на почту <b>mirage@kino.ru</b></p>
    <br>
<p>Мы работаем ежедневно с 10:00 до 22:00.</p>
<p>Ждем вас в нашем кинотеатре!</p>
</div>
<?php $had->foot();?>
</body>
</html>


