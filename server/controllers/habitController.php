<?php

// SERVICES
require_once __DIR__ ."/../services/responseService.php";
require_once __DIR__ ."/../services/habitServices.php";

// LOGGER
require_once __DIR__ ."/../logs/logMessage.php";

// UTILS
require_once __DIR__ ."/../utils/getBodyData.php";

class HabitController{

    public static function getUserHabits($userId){
        if(!$userId){
            ResponseService::errorResponse( "User id not provided" , 400);
        } 
        try{
            $userHabits = HabitServices::getUserHabits($userId);
            ResponseService::okResponse($userHabits);
        }catch(Exception $ex){
            logMessage("HABIT CONTROLLER | GET USER HABITS | ". $ex->getMessage());
            echo ResponseService::errorResponse( "Failed to get user habits ");
        }
    }

    public static function getUnaddedHabits($userId){
        if(!$userId){
            ResponseService::errorResponse( "user id not provided" , 400);
        }
        try{
            $habits = HabitServices::getUnaddedHabits($userId);
            ResponseService::okResponse($habits);
        }catch(Exception $ex){
            logMessage("HABIT CONTROLLER | GET UNADDED HABITS | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to get all habits ");
        }
    }

    public static function addUserHabits($userId){
        if(!$userId){
            ResponseService::errorResponse( "user id not provided" , 400);
        }

        $data = getBodyData();

        if(!isset($data["habitIds"])){
            ResponseService::errorResponse( "Habit ids not provided");
        }

        $habitIds = $data["habitIds"];
        try{
            HabitServices::addHabits($userId , $habitIds);
            echo ResponseService::okResponse();
        }catch(Exception $ex){
            logMessage("HABIT CONTROLLER | ADD USER HABITS | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to add all habits ");
        }   
    }

    public static function deactivateHabit($userId , $habitId){
        if(!$userId || !$habitId){
            ResponseService::errorResponse("Missing arguments");
        } 
        try{
            HabitServices::deactivateHabits($userId , $habitId);
            ResponseService::okResponse();
        }catch(Exception $ex){
            logMessage("HABIT CONTROLLER | DEACTIVATE HABITS | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to deactivate all habits ");
        }
    }

    public static function activateHabit($userId , $habitId){
        if(!$userId || !$habitId){
            ResponseService::errorResponse("Missing arguments");
        } 
        try{
            HabitServices::activateHabit($userId , $habitId);
            ResponseService::okResponse();
        }catch(Exception $ex){
            logMessage("HABIT CONTROLLER | ACTIVATE HABIT | ". $ex->getMessage());
            ResponseService::errorResponse("Failed to deactivate all habits ");
        }
    }

    public static function deleteHabit($userId , $habitId){
        if(!$userId || !$habitId){
            ResponseService::errorResponse("Missing arguments");
        } 
        try{
            HabitServices::deleteHabit($userId , $habitId);
            ResponseService::okResponse();
        }catch(Exception $ex){
            logMessage("HABIT CONTROLLER | DELETE HABIT | ". $ex->getMessage());
            ResponseService::errorResponse( "Failed to delete habits ");
        }
    }
}