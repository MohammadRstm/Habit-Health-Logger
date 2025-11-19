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

    public static function getUnaddedHabits($userId){
        try{
            $habits = HabitServices::getUnaddedHabits($userId);
            echo ResponseService::okResponse($habits);
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Server error , failed to get all habits ". $ex->getMessage()]);
        }
    }

    public static function addUserHabits($userId){
        if(!$userId) echo ResponseService::errorResponse(["message" => "user id not provided"]);
        $data = json_decode(file_get_contents("php://input") , true);
        if($data){
            if(isset($data["habitIds"])){
                $habitIds = $data["habitIds"];
                try{
                    $are_added = HabitServices::addHabits($userId , $habitIds);
                    echo ResponseService::okResponse($are_added);
                }catch(Exception $ex){
                    echo ResponseService::errorResponse(["message" => "Server error , failed to add all habits ". $ex->getMessage()]);
                }
            }else{
                echo ResponseService::errorResponse(["message" => "Habit ids not provided"]);
            }
        }else{
            echo ResponseService::errorResponse(["message" => "data not provided"]);
        }
    }

    public static function deactivateHabit($userId , $habitId){
        if(!$userId || !$habitId) echo ResponseService::errorResponse(["message" => "missing arguments"]);
        try{
            HabitServices::deactivateHabits($userId , $habitId);
            echo ResponseService::okResponse(true);
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Server error , failed to deactivate all habits ". $ex->getMessage()]);
        }
    }

    public static function activateHabit($userId , $habitId){
        if(!$userId || !$habitId) echo ResponseService::errorResponse(["message" => "missing arguments"]);
        try{
            HabitServices::activateHabit($userId , $habitId);
            echo ResponseService::okResponse(true);
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Server error , failed to deactivate all habits ". $ex->getMessage()]);
        }
    }

    public static function deleteHabit($userId , $habitId){
        if(!$userId || !$habitId) echo ResponseService::errorResponse(["message" => "missing arguments"]);
        try{
            HabitServices::deleteHabit($userId , $habitId);
            echo ResponseService::okResponse(true);
            
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Server error , failed to delete habits ". $ex->getMessage()]);
        }

    }

}