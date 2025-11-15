<?php

require_once __DIR__ ."/../database/db_connection.php";

try{

    $entry_details = "CREATE TABLE entry_details(
        id INT(11) AUTO_INCREMENT PRIMARY KEY,

        -- sleep metric
        sleep_duration_minutes INT null,

        -- movement/exercise metrics
        exercise_duration_minutes INT null,
        exercise_type VARCHAR(100) null,
        steps INT null,

        -- nutrition metrics
        meals_count INT null,
        water_ml INT null,
        estimated_calories INT null,

        food_items JSON null,-- list of meals
        coffee_count INT null,
        energy_drinks_count INT null,
        caffeine_mg_estimate INT null,

        -- emotional metrics
        mood VARCHAR(100) null,
        stress_level INT null,-- out of 10 
        notes VARCHAR(255) null,-- extracted key words or phrases

        -- productivity metrics
        screen_time_minutes INT null,
        study_minutes INT null,
        work_minutes INT null,
        custom_habits JSON null,-- list of user specific habits (grows over time)

        -- Alcohol/Smoking metrics
        alcohols_ml INT null,
        cigaretts_count INT null,

        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        );
    ";

    if(!$conn->query($entry_details)){
        throw new Exception("Failed to create entry details table");
    }

    $alter_entries_table = "ALTER TABLE entries
    ADD COLUMN entry_details_id INT(11) NULL AFTER user_id,
    DROP COLUMN json_response,
    ADD CONSTRAINT fk_entries_details
        FOREIGN KEY (entry_details_id)
        REFERENCES entry_details(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE;
    ";

    if(!$conn->query($alter_entries_table)){
        throw new Exception("Failed to alter entries table");
    }



}catch(Exception $err){
    die("Error in migration 002 " . $err->getMessage());
}