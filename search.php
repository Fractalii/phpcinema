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
    <style>
        .search-box {
            background-color: black;
            padding: 10px;
            margin: 20px;
        }

        .search-input {
            width: 80%;
            height: 30px;
            border: none;
            outline: none;
            font-size: 18px;
            color: black;
        }

        .search-button {
            width: 15%;
            height: 30px;
            border: none;
            outline: none;
            background-color: red;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .movie-info {
            width: 100%;
            border: 5px solid red;
            display: flex;
            margin-bottom: 8px;
        }

        .movie-title {
            width: 50%;
            height: 100%;
            padding: 10px;
        }

        .movie-title img {
            max-height: 250px;
            padding-left: 50px;
        }

        .movie-details {
            width: 50%;
            height: 100%;
            padding: 10px;
        }
    </style
</head>
<body>
<?php
    require_once("classes/class_hat_foot.php");
    require_once("classes/class_baza.php");
    $had = new hat_foot();
    $had->had();
    $base = new baza();
    if (isset($_POST['ok'])) {
        $getf = $base->connection->prepare("SELECT films.id, title, description, duration, image, number FROM films, age WHERE films.age = age.id AND title LIKE '%".$_POST['quest']."%'");
        $getf->execute();
        $filmi = $getf->fetchALL(PDO::FETCH_OBJ);
    }
?>

<div class="search-box">
    <form action="" method="post">
        <input type="text" name="quest" class="search-input" placeholder="Введите запрос...">
        <button type="submit" name="ok" class="search-button">Поиск</button>
    </form>
</div>

<?php
if (isset($filmi))
foreach($filmi as $film):?>
<a href="film.php?id=<?php echo $film->id?>">
<div class="movie-info">
    <div class="movie-title">
        <h1><?php echo $film->title?></h1>
        <img src="films/<?php echo $film->image?>" alt="Постер фильма">
    </div>
    <div class="movie-details">
        <p><strong>Возрастной рейтинг:</strong> <?php echo $film->number?></p><br>
        <p><strong>Продолжительность:</strong> <?php echo $film->duration?> минут</p><br>
        <p><strong>Описание:</strong> <?php echo $film->description?></p>
    </div>
</div>
</a>
<?php endforeach; ?>


<?php $had->foot();?>
</body>
</html>


