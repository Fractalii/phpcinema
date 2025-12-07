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
        .hhedr {
            margin-top: 10px;
            text-align: center;
            font-family: 'Comfortaa', cursive;
        }
        .movies {
            margin: 30px;
            flex-wrap: wrap;
            justify-content: space-around;
        }
        .poster {
            margin: 10px;
            text-align: center;
        }
        .poster img {
            width: 200px;
            height: 300px;
            border-radius: 10px;
        }
        .caption {
            max-width: 200px;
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
    $getf = $base->connection->prepare("SELECT * FROM films WHERE id in (SELECT film FROM seanses)");
    $getf->execute();
    $filmi = $getf->fetchALL(PDO::FETCH_OBJ);

?>
    <div class="hhedr">
        <h1>Сейчас в кино:</h1>
    </div>
    <div class="movies" style="display: flex;">
        <?php foreach($filmi as $film):?>
        <div class="poster">
            <a href="film.php?id=<?php echo $film->id?>">
            <img src="films/<?php echo $film->image?>" alt="Movie poster">
            <p class="caption"><?php echo $film->title?></p>
            </a>
        </div>
        <?php endforeach; ?>



    </div>

<?php $had->foot();?>
</body>
</html>


