<?php
require_once __DIR__ ."/../services/entryServices.php";
require_once __DIR__ ."/../services/responseService.php";
class EntryController{
    public static function registerEntry(){
        $data = json_decode(file_get_contents("input:/php") , true);
        if(isset($data)){
            if(isset($data["freeText"]) && isset($data["userInfo"])){
                $freeTextEntry = trim($data["freeText"]);
                $userInfo = $data["userInfo"];

                $inserted_id = EntryServices::registerEntry($userInfo , $freeTextEntry);
                if($inserted_id !== null){
                    ResponseService::okResponse(["message" => $inserted_id]);
                }else{
                    ResponseService::errorResponse(["error" => "Failed to register entry"]);
                }
            }else{
                ResponseService::errorResponse(["error" => "Data fields are missing"]);
            }
        }else{
            ResponseService::errorResponse(["error" => "Data has not been provided"]);
        }
    }

}