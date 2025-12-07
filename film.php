<?php
require_once("classes/class_hat_foot.php");
require_once("classes/class_baza.php");
$base = new baza();
$getf = $base->connection->prepare("SELECT * FROM films WHERE id = ".$_GET['id']);
$getf->execute();
$film = $getf->fetch(PDO::FETCH_OBJ);
?>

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

        .row {
            display: flex;
            flex-direction: row;

            align-items: flex-start;
            width: 100%;
        }

        .column {
            display: flex;
            flex-direction: column;
            border-radius: 10px;
            border: solid red;
            padding: 10px;
            width: 300px;
            margin-top: 10px;
        }

        .poster {
            width: 40%;
            margin: 10px;
        }

        .poster img {
            width: 100%;
        }

        .info {
            width: 50%;
            margin: 10px;
        }

        .info h1 {
            text-align: left;
        }

        .description {
            text-align: justify;
            margin: 10px;
            width: 90%;
            border-radius: 10px;
            border: solid red;
            padding: 10px;
            font-size: 1.2em;
        }

        .top {
            font-weight: bold;
            margin: auto;
            margin-bottom: 8px;
        }
    </style
</head>
<body>
<?php

    $had = new hat_foot();
    $had->had();

?>
<div>
    <div class="row">
        <div class="poster">
            <img src="films/<?php echo $film->image?>" alt="Постер фильма">
        </div>
        <div class="info">
            <h1><?php echo $film->title?></h1>

            <div class="column">
                <h2 class="top">Информация</h2>
                <p><b>Жанры:</b>
                    <?php
                    foreach($base->connection->query("SELECT genre.name FROM films JOIN filmsgenres ON films.id = filmsgenres.film JOIN genre ON filmsgenres.genre = genre.id WHERE films.id = $film->id")->fetchAll(PDO::FETCH_COLUMN) as $genre) {
                        echo $genre." ";
                    }
                    ?></p>
                <p><b>Возрастной рейтинг:</b> <?php echo $base->connection->query("SELECT number FROM age WHERE id =".$film->age)->fetch()["number"]?></p>
                <p><b>Продолжительсность:</b> <?php echo $film->duration?> минут</p>
            </div>

            <div class="column">
                <h2 class="top">Сеансы:</h2>
                <?php
                foreach($base->connection->query("SELECT date FROM `seanses` WHERE film = $film->id")->fetchAll(PDO::FETCH_COLUMN) as $seanse) {
                    echo $seanse."<br>";
                }
                ?>
            </div>


        </div>
    </div>
    <p class="description"><?php echo $film->description?></p>
</div>



<?php $had->foot();?>
</body>
</html>


