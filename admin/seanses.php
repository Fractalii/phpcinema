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
    <title>Сеансы</title>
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
    $gdatetime = $_POST["gdatetime"];
    $gdatetime = DateTime::createFromFormat("Y-m-d\TH:i", $gdatetime);
    $gdatetime = $gdatetime->format("Y-m-d H:i:s");
    $film = $_POST['film_id'];
    $base->connection->query("INSERT INTO seanses (film, date) VALUES ($film, '$gdatetime')");
}
if(isset($_GET['delete'])) {
    $delete = $_GET['delete'];
    $base->connection->query("DELETE FROM seanses WHERE id = $delete");
}


// SQL-запрос
$sql = "SELECT * FROM seanses";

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
$id = 9999;
foreach ($data as $row) {
    echo "<tr>";
    foreach ($row as $value) {
        if ($i == 0) {
            $id = $value;
        }
        echo "<td>$value</td>";
        $i++;
    }
    $i = 0;
    echo "<td><a href='".$_SERVER["PHP_SELF"]."?delete=" . $id . "'>Delete</a></td>";
    echo "<td><a href='update.php?id=" . $row["id"] . "'>Update</a></td>";
    echo "</tr>";
}
echo "</table>";
?>



<form method="post" action="" enctype="multipart/form-data" style="margin-top: 50px">
    <div style="color: white; background-color: black; padding: 10px;">
        <h1>Добавление сенса</h1>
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
        <p>Дата:</p>
        <input type="datetime-local" name="gdatetime" id="inputDateTime" required>
    </div>
    <div style= "text-align: center; margin: 10px;">
        <button name="ok" type= "submit" style= "color: white; background-color: red; padding: 10px; border-radius: 5px;">Отправить</button>
    </div>
</form>

<?php $had->foot();?>
</body>
</html>