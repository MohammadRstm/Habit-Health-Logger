<?php

require_once __DIR__ ."/../services/responseService.php";
require_once __DIR__ ."/../services/habitServices.php";

class HabitController{

    public static function getUserHabits($userId){
        if(!$userId) echo ResponseService::errorResponse(["message" => "user id not provided"]);
        try{
            $userHabits = HabitServices::getUserHabits($userId);
            echo ResponseService::okResponse($userHabits);
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Server error , failed to get user habits ". $ex->getMessage()]);
        }
    }
}