<?php

require_once __DIR__ ."/../database/db_connection.php";


try{

    $addAdmin = "INSERT INTO users(first_name , last_name , role_id , email , password , birth_date)
                    VALUES('admin' , '1' , 1 , 'mhmd@example.com' , '6faba6e4ed724c5b54fad19eca98923e2198cdbba78db5e74672c83217fb33a6' , '1990-01-01')";
    if(!$conn->query($addAdmin)){
        throw new Exception("Failed to execute insertion of admin user");
    }

    $alterHabits = "ALTER TABLE user_habits ADD COLUMN activated TINYINT(1) NOT NULL DEFAULT 1;";
    if(!$conn->query($alterHabits)){
        throw new Exception("Failed to add tracking option to habits");
    }
}catch(Exception $ex){
    die($ex->getMessage());
}












