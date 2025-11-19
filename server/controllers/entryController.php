<?php
// Services
require_once __DIR__ ."/../services/entryServices.php";
require_once __DIR__ ."/../services/responseService.php";
require_once __DIR__ ."/../services/habitServices.php";

// logger
require_once __DIR__ ."/../logs/logMessage.php";

// utils
require_once __DIR__."/../utils/validateBodyData.php";

class EntryController{
    public static function registerEntry($userId){
        // validate rout params
        if(!$userId){
            ResponseService::errorResponse("User Id field is missing");
        }

        $data = validateBody();
        if(!isset($data["freeText"])){
            ResponseService::errorResponse("Missing free text argument");
        }

        try{
            // get feedback & send it to user first
            $immediateFeeBack = EntryServices::processEntry($data["freeText"] , $userId);
            ResponseService::okResponse( $immediateFeeBack);

        }catch(Exception $ex){
            logMessage("ENTRY CONTROLLER | REGISTER ENTRY |". $ex->getMessage());
            ResponseService::errorResponse("Failed to register entry");
        }
    }

    public static function getWeeklySummary($userId){
        if(!$userId){
            ResponseService::errorResponse("User id not provided" , 400);
        }
        try{
            $weeklySummary = EntryServices::getWeeklySummary($userId);
            ResponseService::okResponse($weeklySummary);
        }catch(Exception $ex){
            logMessage("ENTRY CONTROLLER | GET WEEKLY SUMMARY |". $ex->getMessage());
            ResponseService::errorResponse( "Failed to get weekly summary");
        }
    }

    public static function getUserLogs($userId){
        if(!$userId) {
            ResponseService::errorResponse( "User id not provided" , 400);
        }
        try{
            $userLogs = EntryServices::getUserLogs($userId);
            ResponseService::okResponse($userLogs);
        }catch(Exception $ex){
            logMessage("ENTRY CONTROLLER | GET USER LOGS |". $ex->getMessage());
            ResponseService::errorResponse( "Failed to get user logs");
        }
    }

    public static function deleteUserEntry($entryId){
        if(!$entryId) {
            ResponseService::errorResponse( "Entry id not provided" , 400);
        }
        try{
            EntryServices::deleteUserLog($entryId);
            ResponseService::okResponse("entry successfuly deleted");
        }catch(Exception $ex){
            logMessage("ENTRY CONTROLLER |  DELETE USER ENTRY |". $ex->getMessage());
            ResponseService::errorResponse("Failed to get user logs");
        }
    }

    public static function updateUserEntry($userId , $entryId){
        if(!$userId || !$entryId) {
            ResponseService::errorResponse( "Missing arguments" , 400);
        }

        $data = validateBody();
        if(!isset($data["newRawText"])){
            ResponseService::errorResponse( "Raw text not provided");
        }

        try{
            EntryServices::updateUserLog($userId , $entryId , $data["newRawText"]);
            ResponseService::okResponse(["message" => "entry successfuly updated"]);
        }catch(Exception $ex){
            logMessage("ENTRY CONTROLLER |  UPDATE USER ENTRY |". $ex->getMessage());
            ResponseService::errorResponse(["message" => "Failed to get user logs". $ex->getMessage()]);
        }
    }
}