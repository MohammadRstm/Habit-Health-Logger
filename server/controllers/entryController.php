<?php
require_once __DIR__ ."/../services/entryServices.php";
require_once __DIR__ ."/../services/responseService.php";
class EntryController{
    public static function registerEntry(){
        $data = json_decode(file_get_contents("php://input") , true);
        if(!$data){
            if(isset($data["freeText"]) && isset($data["userInfo"])){
                $freeTextEntry = trim($data["freeText"]);
                $userInfo = $data["userInfo"];
                try{
                    $entryResponse = EntryServices::registerEntry($userInfo , $freeTextEntry);
                    echo ResponseService::okResponse( $entryResponse);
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



}