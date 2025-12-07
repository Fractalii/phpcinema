<?php
session_start();
if(isset($_SESSION['admin']))
    //unset($_SESSION['admin']);
    header("location:main.php");
if(isset($_POST['ok']))
{
    if(( $_POST['nm']=='admin' )
        && md5($_POST['pas'])=='ee95a16d763ab0d26ee62c53056df928' )
    {
        $_SESSION['admin']='admin';
        header("location:main.php");
    }
    else
        echo "<p>Неверный логин/пароль</p>";
}?>

<!doctype html>
<html lang="ru">
<head>
    <link rel="stylesheet" href="../css/style.css">
    <meta charset="UTF-8">
    <title>Вход</title>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa&display=swap" rel="stylesheet">
    <style>
        .loginhead {
            margin-top: 100px;
            color: white;
            font-family: 'Comfortaa', cursive;
        }
        input {
            width: 300px;
            height: 40px;
            border: 2px solid black;
            border-radius: 10px;
            padding: 10px;
            font-size: 18px;
            margin-top: 6px;
        }

        input:focus {
            outline: none;
            border-color: red;
        }

        input::placeholder {
            color: gray;
        }
        button {
            width: 100px;
            height: 40px;
            border: 2px solid black;
            border-radius: 10px;
            background-color: white;
            color: black;
            font-size: 18px;
            margin-top: 6px;
        }

        button:hover {
            background-color: red;
            color: white;
        }

        button:focus {
            outline: none;
        }
        body {
            text-align: center;
        }
        p {
            font-family: "Arial", sans-serif;
            color: #670404;
            border-radius: 10px;
            border: solid #e03939 2px;
            padding: 5px;
            background-color: #da4e4e;
            width: 200px;
            position: absolute;
            margin-left: auto;
            margin-right: auto;
            left: 0;
            right: 0;
            margin-top: -50px;
        }

    </style>
</head>
<body>
<h2 class="loginhead">Вход в аккаунт</h2>
<form class="loginform" method="post">
    <div class="divlogin">
        <input type="text" name="nm" placeholder="Логин">
    </div>
    <div class="divlogin">
        <input name="pas" type="password" placeholder="Пароль">
    </div>
    <button type="submit" name="ok">Войти</button>
</form>

</body>
</html>