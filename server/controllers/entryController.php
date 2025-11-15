<?php
require_once __DIR__ ."/../services/entryServices.php";
require_once __DIR__ ."/../services/responseService.php";
class EntryController{
    public static function registerEntry(){
        $data = json_decode(file_get_contents("php://input") , true);
        if(isset($data)){
            if(isset($data["freeText"]) && isset($data["userInfo"])){
                $freeTextEntry = trim($data["freeText"]);
                $userInfo = $data["userInfo"];

                $entryResponse = EntryServices::registerEntry($userInfo , $freeTextEntry);
                if($entryResponse !== null){
                    echo ResponseService::okResponse(["message" => $entryResponse]);
                }else{
                    echo ResponseService::errorResponse(["error" => "Failed to register entry"]);
                }
            }else{
                echo ResponseService::errorResponse(["error" => "Data fields are missing"]);
            }
        }else{
            echo ResponseService::errorResponse(["error" => "Data has not been provided"]);
        }
    }



}