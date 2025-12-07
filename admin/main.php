<?php
session_start();
if(empty($_SESSION)) {
    header("location:../index.php");
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админка</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&display=swap" rel="stylesheet">
</head>
<body>
<?php
require_once("../classes/class_hat_foot.php");
$had = new hat_foot();
$had->had();
?>
<a href="films.php">Фильмы</a>
<a href="ages.php">Возраста</a>
<a href="genres.php">Жанры</a>
<a href="filmsgenres.php">Жанры фильмов</a>
<a href="seanses.php">Сеансы</a>
<?php $had->foot();?>
</body>
</html>