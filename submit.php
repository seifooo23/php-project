<?php 
$title = $_POST["title"];
$message = $_POST["message"];
$date = $_POST["date"];

$state = $connection->prepare("INSERT INTO entities(title, message, date) VALUES(:title, :message, :date)");
$state->bindValue(":title", $title, PDO::PARAM_STR);
$state->bindValue(":message", $message, PDO::PARAM_STR);
$state->bindValue(":date", $date, PDO::PARAM_STR);