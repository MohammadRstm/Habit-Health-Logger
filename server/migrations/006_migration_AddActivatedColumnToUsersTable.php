<?php

require_once __DIR__ ."/../database/db_connection.php";

try{
    $sql = "ALTER TABLE users ADD COLUMN activated TINYINT(1) DEFAULT 1";
    if(!$conn->query($sql)){
        throw new Exception("Couldn't add activated row to users table");
    }
    echo "Column added";
}catch(Exception $ex){
    die($ex->getMessage());
}