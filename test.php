<?php 

var_dump($_FILES);
if(!empty($_FILES["image"]) && !empty($_FILES["image"])) {
    if ($_FILES["image"]["error"] == 0 && $_FILES["image"]["size"] > 0) {
        move_uploaded_file( $_FILES["image"]["tmp_name"], __DIR__ . "/images/" . $_FILES["image"]["name"]);
    }
};

