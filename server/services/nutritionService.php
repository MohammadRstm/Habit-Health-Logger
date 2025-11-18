<?php
require_once __DIR__."/../models/Entry.php";
require_once __DIR__."/../database/db_connection.php";
require_once __DIR__."/../services/openAiServices/nutritionAiService.php";

class NutritionService{

    public static function getNutritionAdvice($nutritionistData , $userId){
        global $conn;

        if(!is_array($nutritionistData))
             throw new Exception("Wrong data structure");
        if(!isset($nutritionistData["mode"]) || !isset($nutritionistData["goal"]))
            throw new Exception("Missing required fields");
        
        $mode = $nutritionistData["mode"];
        $goal = $nutritionistData["goal"];
        
        // get log details 
        $lastWeeksDetails = Entry::getWeeklyLogs($conn,$userId);
        if(count($lastWeeksDetails) === 0 ){
            return [];
        } 

        $nutritionAdvice = NutritionAiService::getNutritionAdvice($lastWeeksDetails,$mode , $goal);// from open ai services
        if($nutritionAdvice)
            return $nutritionAdvice;
        else 
            return null;        
    }
}