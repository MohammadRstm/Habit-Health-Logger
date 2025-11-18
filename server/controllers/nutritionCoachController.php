<?php
require_once __DIR__ ."/../services/responseService.php";
require_once __DIR__ ."/../services/nutritionService.php";
require_once __DIR__ ."/../services/nutritionService.php";

class NutritionCoachController{

    public static function getNutritionistAdvice($userId){
        if(!$userId){
            echo ResponseService::errorResponse(["message" => "user id not provided"]);
            return;
        }
        $data = json_decode(file_get_contents("php://input") , true);
        if(!$data){
            echo ResponseService::errorResponse(["message" => "data not provided"]);
            return;
        }
        if(!isset($data["nutritionistData"])){
            echo ResponseService::errorResponse(["message" => "required fields not provided"]);
            return;
        }
        try{
            $advice = NutritionService::getNutritionAdvice( $data["nutritionistData"] , $userId);
            echo ResponseService::okResponse($advice);
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Unable to get nutritionist advice". $ex->getMessage()]);
        }
    }
}