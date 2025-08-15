<?php 
$title = $_POST["title"] ?? '';
$message = $_POST["message"] ?? '';
$date = !empty($_POST['date']) ? $_POST['date'] : null;
$image = null;

$state = $connection->prepare("INSERT INTO entities(title, message, date, image) VALUES(:title, :message, :date, :image)");
$state->bindValue(":title", $title, PDO::PARAM_STR);
$state->bindValue(":message", $message, PDO::PARAM_STR);
$state->bindValue(":date", $date, PDO::PARAM_STR);
$state->bindValue(":image", $image, PDO::PARAM_STR);

var_dump($_FILES);
if (!empty($_FILES["image"]) && $_FILES["image"]["error"] == 0 && $_FILES["image"]["size"] > 0) {
    $imageName = basename($_FILES["image"]["name"]);
    $targetPath = __DIR__ . "/images/" . $imageName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetPath)) {
        $image = $imageName; // store only file name in DB
    }
};