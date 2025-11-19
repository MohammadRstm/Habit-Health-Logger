<?php
// SERVICES
require_once __DIR__ ."/../services/responseService.php";
require_once __DIR__ ."/../services/nutritionService.php";

// UTILS
require_once __DIR__."/../utils/getBodyData.php";

// LOGGER
require_once __DIR__."/../logs/logMessage.php";

class NutritionCoachController{

    public static function getNutritionistAdvice($userId){
        if(!$userId){
            ResponseService::errorResponse("User id not provided");
        }

        $data = getBodyData();

        if(!isset($data["nutritionistData"])){
            ResponseService::errorResponse("Nutritionist Data field not provided");
        }

        $nutritionistData = $data["nutritionistData"];

        if(!isset($nutritionistData["mode"]) || !isset($nutritionistData["goal"])){
            throw new Exception("Missing required fields (mode & goal");
        }
            
        try{
            $advice = NutritionService::getNutritionAdvice( $nutritionistData , $userId);
            ResponseService::okResponse($advice);
        }catch(Exception $ex){
            logMessage("NUTRITIONIST CONTROLLER | GET NUTRITIONIST ADVICE | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to get nutritionist advice");
        }
    }
}