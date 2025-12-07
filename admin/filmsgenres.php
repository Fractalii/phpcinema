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
    <title>Жанры фильмов</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admins.css">
</head>
<body>
<?php
require_once("../classes/class_hat_foot.php");
require_once("../classes/class_baza.php");
$had = new hat_foot();
$had->had();
$base = new baza();
if(isset($_POST["ok"])) {
    $last_id = $_POST['film_id'];
    if(!empty($_POST["genre"]))
    {
        foreach ($_POST["genre"] as $genre) {
            $base->connection->query("INSERT INTO filmsgenres VALUES ($last_id, $genre)");
        }
    }
}
if(isset($_GET['deletef'])) {
    $deletef = $_GET['deletef'];
    $deleteg = $_GET['deleteg'];
    $base->connection->query("DELETE FROM filmsgenres WHERE film = $deletef AND genre = $deleteg");
}


// SQL-запрос
$sql = "SELECT * FROM filmsgenres";

// Выполнение запроса
$stmt = $base->connection->query($sql, PDO::FETCH_ASSOC);

// Извлечение данных
$data = $stmt->fetchAll();

// Вывод данных в HTML-таблицу
echo "<table>";
// Заголовок таблицы
echo "<tr>";
foreach ($data[0] as $key => $value) {
    echo "<th>$key</th>";
}
echo "<th>Delete</th>";
echo "<th>Update</th>";
echo "</tr>";
// Строки таблицы
$i = 0;
$id1 = 9999;
$id2 = 9999;
foreach ($data as $row) {
    echo "<tr>";
    foreach ($row as $value) {
        if ($i == 0) {
            $id1 = $value;
        }
        if ($i == 1) {
            $id2 = $value;
        }
        echo "<td>$value</td>";
        $i++;
    }
    $i = 0;
    echo "<td><a href='".$_SERVER["PHP_SELF"]."?deletef=" . $id1 . "&deleteg=".$id2 ."'>Delete</a></td>";
    echo "<td><a href='update.php?id=" . $row["id"] . "'>Update</a></td>";
    echo "</tr>";
}
echo "</table>";
?>



<form method="post" action="" enctype="multipart/form-data" style="margin-top: 50px">
    <div style="color: white; background-color: black; padding: 10px;">
        <h1>Выбор жанров</h1>
        <p>Выберите фильм:</p>
        <select name="film_id">
            <option value="">Выберите фильм</option>
            <?php
            $getf = $base->connection->prepare("SELECT * FROM films");
            $getf->execute();
            $filmi = $getf->fetchALL(PDO::FETCH_OBJ);
            foreach($filmi as $film) {
                echo "<option value='$film->id'>$film->title</option>";
            }
            ?>
        </select>
        <p>Жанр:</p>
        <input type="checkbox" id="action" name="genre[]" value="1">
        <label for="action">Боевик</label>
        <input type="checkbox" id="comedy" name="genre[]" value="2">
        <label for="comedy">Комедия</label>
        <input type="checkbox" id="romance" name="genre[]" value="3">
        <label for="romance">Драма</label>
        <input type="checkbox" id="thriller" name="genre[]" value="4">
        <label for="thriller">Триллер</label>
        <input type="checkbox" id="horror" name="genre[]" value="5">
        <label for="horror">Ужасы</label>
        <input type="checkbox" id="sci-fi" name="genre[]" value="6">
        <label for="sci-fi">Фантастика</label>
        <input type="checkbox" id="fantasy" name="genre[]" value="7">
        <label for="fantasy">Фэнтези</label>
        <input type="checkbox" id="detective" name="genre[]" value="8">
        <label for="detective">Детектив</label>
        <input type="checkbox" id="animation" name="genre[]" value="9">
        <label for="animation">Анимация</label>
        <input type="checkbox" id="historical" name="genre[]" value="10">
        <label for="historical">Исторический</label>
    </div>
    <div style= "text-align: center; margin: 10px;">
        <button name="ok" type= "submit" style= "color: white; background-color: red; padding: 10px; border-radius: 5px;">Отправить</button>
    </div>
</form>

<?php $had->foot();?>
</body>
</html>