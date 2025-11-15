<?php
require_once __DIR__ ."/../services/responseService.php";
require_once __DIR__ ."/../services/nutritionService.php";
class NutritionCoachController{

    public static function getNutritionAdvice($userId){
        if($userId){
            $nutritionAdvice = getNutritionAdvice($userId);
            if($nutritionAdvice){
                echo ResponseService::okResponse($nutritionAdvice);
            }else{
                echo ResponseService::errorResponse(["message" => "Failed to get nutrition's advice"]);
            }
        }else{
            echo ResponseService::errorResponse(["message" => "user id not provided"] , 402);
        }
    }
}