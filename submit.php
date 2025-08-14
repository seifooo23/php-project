<?php 
if(!empty($_POST["title"])){
    $title = $_POST["title"];
}
if(!empty($_POST["message"])){
    $message = $_POST["message"];
}
if(!empty($_POST["date"])){
    $date = $_POST["date"];
}

$state = $connection->prepare("INSERT INTO entities(title, message, date) VALUES(:title, :message, :date)");
$state->bindValue(":title", $title, PDO::PARAM_STR);
$state->bindValue(":message", $message, PDO::PARAM_STR);
$state->bindValue(":date", $date, PDO::PARAM_STR);