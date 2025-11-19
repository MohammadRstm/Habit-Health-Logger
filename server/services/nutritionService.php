<?php
// MODELS
require_once __DIR__."/../models/Entry.php";

// DB CONNECTION
require_once __DIR__."/../database/db_connection.php";

// OPENAI SERVICES
require_once __DIR__."/../services/openAiServices/nutritionAiService.php";

// UTILS
require_once __DIR__."/../utils/userExists.php";

class NutritionService{

    public static function getNutritionAdvice($nutritionistData , $userId){
        global $conn;

        checkIfUserExists($userId);
    
        // get log details 
        $lastWeeksDetails = Entry::getWeeklyLogs($conn,$userId);

        $nutritionAdvice = static::processWeeklyLogs($lastWeeksDetails , $nutritionistData);
        if(!$nutritionAdvice) throw new Exception("Failed to process weekly logs");

        return $nutritionAdvice;        
    }

    private static function processWeeklyLogs($weeklyLogs , $nutritionistData){

        $nutritionAdvice = NutritionAiService::getNutritionAdvice($weeklyLogs,$nutritionistData["mode"] , $nutritionistData["goal"]);
        if(!$nutritionAdvice) throw new Exception("Failed to get Ai's nutrition advice");
        
        return $nutritionAdvice;
    }
}