<?php

require_once __DIR__ ."/../database/db_connection.php";


try{

    $alter = "ALTER TABLE user_habits 
            ADD COLUMN points INT(11) DEFAULT 0";
    if(!$conn->query($alter)){
        throw new Exception("Failed to alter user_habits table");
    }
    
}catch(Exception $ex){
    die($ex->getMessage());
}
