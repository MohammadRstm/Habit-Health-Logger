<?php
require_once __DIR__ ."/../services/entryServices.php";
require_once __DIR__ ."/../services/responseService.php";
require_once __DIR__ ."/../logs/logMessage.php";
require_once __DIR__ ."/../services/habitServices.php";
class EntryController{
    public static function registerEntry($userId){
        $data = json_decode(file_get_contents("php://input") , true);
        if($data){
            if(isset($data["freeText"]) && $userId){
                $freeTextEntry = trim($data["freeText"]);
                    try{
                        // get feedback & send it to user first
                        $immediateFeeBack = EntryServices::getFeedBack($freeTextEntry);
                        $response = ResponseService::okResponse( $immediateFeeBack);

                        self::sendImmediateResponse($response);
                        // save entry & entry details
                        $entryResponse = EntryServices::registerEntry($userId , $freeTextEntry);
                        // update tracked habit
                        $updated_habits = HabitServices::updateHabits($userId , $entryResponse["entryDetails"]);
                        if($updated_habits) echo ResponseService::okResponse("habits updated successfully");
                        else echo ResponseService::errorResponse(["message" => "failed to upgrade habits"]);

                }catch(Exception $ex){
                    echo ResponseService::errorResponse(["message" => "Failed to register entry" . $ex->getMessage()]);
                }
            }else{
                echo ResponseService::errorResponse(["message" => "Data fields are missing"]);
            }
        }else{
            echo ResponseService::errorResponse(["message" => "Data has not been provided"]);
        }
    }

    public static function getWeeklySummary($userId){
        if(!$userId){
            echo ResponseService::errorResponse(["message" => "User id must be provided"] , 402);
            return;
        }
        try{
            $weeklySummary = EntryServices::getWeeklySummary($userId);
            echo ResponseService::okResponse($weeklySummary);
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Failed to get weekly summary ". $ex->getMessage()]);
        }
    }

    // close the http request and send data
    private static function sendImmediateResponse($response) {
        // turn off output buffering
        while (ob_get_level() > 0) {
            ob_end_clean();
        }


        // tell browser we're done sending data
        header("Content-Type: application/json");
        header("Connection: close");
        header("Content-Length: " . strlen($response));

        // send response
        echo $response;

        // flush it
        flush();
        // just took it off of someone in overflaw don't know what it does
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request(); 
        }else{
            ignore_user_abort(true);
        }
    }

    public static function getUserLogs($userId){
        if(!$userId) {
            echo ResponseService::errorResponse(["message" => "User id must be provided"] , 402);
            return;
        }
        try{
            $userLogs = EntryServices::getUserLogs($userId);
            echo ResponseService::okResponse($userLogs);
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Failed to get user logs". $ex->getMessage()]);
        }
    }

    public static function deleteUserEntry($entryId){
        if(!$entryId) {
            echo ResponseService::errorResponse(["message" => "Entry id must be provided"] , 402);
            return;
        }
        try{
            EntryServices::delteUserLog($entryId);
            echo ResponseService::okResponse("entry successfuly deleted");
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Failed to get user logs". $ex->getMessage()]);
        }
    }

    public static function updateUserEntry($userId , $entryId){
        if(!$entryId || !$entryId) {
            echo ResponseService::errorResponse(["message" => "Missing arguments"] , 402);
            return;
        }

        $data = json_decode(file_get_contents("php://input") , true);
        if(!$data){
            echo ResponseService::errorResponse(["message" => "Failed to get request data"]);
            return;
        }
        if(isset($data["newRawText"])){
            $rawText = $data["newRawText"];
        }else{
            echo ResponseService::errorResponse(["message" => "Raw text not provided"]);
            return;
        }
        try{
            EntryServices::updateUserLog($userId , $entryId , $rawText);
            echo ResponseService::okResponse("entry successfuly updated");
        }catch(Exception $ex){
            echo ResponseService::errorResponse(["message" => "Failed to get user logs". $ex->getMessage()]);
        }
    }
}