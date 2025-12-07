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
    <title>Фильмы</title>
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
    $get_id = $base->connection->prepare("SELECT id FROM films ORDER BY id DESC LIMIT 1");
    $get_id->execute();
    $last_id = $get_id->fetch(PDO::FETCH_ASSOC)["id"] + 1;
    $file_tmp = $_FILES['image']['tmp_name'];
    $file_name = $_FILES['image']['name'];
    $file_format = $_FILES['image']['format'];
    move_uploaded_file($file_tmp, "../films/".$last_id.".jpg");
    $base->connection->query("INSERT INTO films (title, description, age, duration, image) VALUES ('".$_POST['title']."', '".$_POST['description']."',".$_POST['age'].", ".$_POST['duration'].", '".$last_id.".jpg') ");

    if(!empty($_POST["genre"]))
    {
        foreach ($_POST["genre"] as $genre) {
            $base->connection->query("INSERT INTO filmsgenres VALUES ($last_id, $genre)");
        }
    }
}
if(isset($_GET['delete'])) {
    $delete = $_GET['delete'];
    $base->connection->query("DELETE FROM films WHERE id = $delete");
}


$limit = 5;
// Получаем номер текущей страницы из параметра page
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
// Вычисляем смещение для запроса
$offset = ($page - 1) * $limit;

// SQL-запрос
$sql = "SELECT * FROM films LIMIT :offset, :limit";

// Выполнение запроса
$stmt = $base->connection->prepare($sql);
$stmt->bindValue (":offset", $offset, PDO::PARAM_INT);
$stmt->bindValue (":limit", $limit, PDO::PARAM_INT);
$stmt->execute();
// Извлечение данных
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = $base->connection->query("SELECT COUNT(*) FROM films")->fetchColumn();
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
$id = 9999;
foreach ($data as $row) {
    echo "<tr>";
    foreach ($row as $value) {
        if ($i == 5) {
            echo "<td><img src='../films/$value'></td>";
        }
        else {
            echo "<td>$value</td>";
        }
        if ($i == 0) {
            $id = $value;
        }
        $i++;
    }
    $i=0;
    echo "<td><a href='".$_SERVER["PHP_SELF"]."?delete=" . $id . "'>Delete</a></td>";
    echo "<td><a href='update.php?id=" . $row["id"] . "'>Update</a></td>";
    echo "</tr>";
}
echo "</table>";


echo '<div>';
for ($j = 1; $j <= ceil($total / $limit); $j++) {
    echo '<a href="?page=' . $j . '">' . $j . '</a> ';
}
echo '</div>';
?>



<form method="post" action="" enctype="multipart/form-data" style="margin-top: 50px">
    <div style="color: white; background-color: black; padding: 10px;">
        <h1>Добавление фильма</h1>
        <p>Название:</p>
        <input type="text" name="title" required>
        <p>Описание:</p>
        <textarea name="description" rows="5" cols="40" required></textarea>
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
        <p>Возраст:</p>
        <select name="age">
            <option value="">Выберите возраст</option>
            <option value="1">0+</option>
            <option value="2">6+</option>
            <option value="3">12+</option>
            <option value="4">16+</option>
            <option value="5">18+</option>
        </select>
        <p>Длительность (в минутах):</p>
        <input type="number" name="duration" min="1" required>
        <p>Изображение:</p>
        <input type= "file" name= "image" accept= "image/*" required>
    </div>
    <div style= "text-align: center; margin: 10px;">
        <button name="ok" type= "submit" style= "color: white; background-color: red; padding: 10px; border-radius: 5px;">Отправить</button>
    </div>
</form>

<?php $had->foot();?>
</body>
</html>