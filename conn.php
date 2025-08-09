<?php 
$servername = "localhost";
$username = "root";
$password = "16328";
$dbname = "entities";

try {
    $connection = new PDO("mysql:host=$servername;dbname=$dbname;", $username, $password);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully<br>";
} catch (PDOException $e) {
    die();
}


?>