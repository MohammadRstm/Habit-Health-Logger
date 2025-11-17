<?php
require_once __DIR__ ."/../database/db_connection.php";

try{

    $habitsTable = "CREATE TABLE IF NOT EXISTS habits(
            id INT(11) PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(255) not null
    )";
    if(!$conn->query($habitsTable)){
        throw new Exception("Failed to execute habits table query");
    }

    $many2ManyHabitsUsers = "CREATE TABLE IF NOT EXISTS  user_habits(
                             user_id INT(11) not null,
                             habit_id INT(11) not null,

                             Primary Key(user_id , habit_id),

                            FOREIGN KEY(user_id) REFERENCES users(id)
                                ON DELETE CASCADE
                                ON UPDATE CASCADE,
                            FOREIGN KEY(habit_id) REFERENCES habits(id)
                                ON DELETE CASCADE
                                ON UPDATE CASCADE 
    )";

    if(!$conn->query($many2ManyHabitsUsers)){
        throw new Exception("Failed to execute user-2-habits table");
    }

    // some predefined habits
    $insertions = "INSERT INTO habits(name) VALUES
                    ('sleep') , ('running') , ('steps');
                ";
    if(!$conn->query($insertions)){
        throw new Exception("Failed to execute insertion onto habits");
    }

}catch(Exception $ex){
    die($ex->getMessage());
}
