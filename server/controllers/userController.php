<?php
require_once __DIR__ ."/../services/openAiServices/entryResponse.php";
require_once __DIR__ ."/../services/userServices.php";
function login(){
    $data = json_decode(file_get_contents("php://input") , true);
    if(isset($data)){
        if(isset($data["loginInfo"])){
            $loginInfo = $data["loginInfo"];
            if(isset($loginInfo["email"]) && isset($loginInfo["password"])){
                try{
                    $userInfo = UserServices::login($loginInfo);
                    echo ResponseService::okResponse($userInfo);
                }catch(Exception $ex){
                    echo ResponseService::errorResponse(["error" => "Server error ". $ex->getMessage()]);
                }
            }else{
                echo ResponseService::errorResponse(["error" => "Missing email or password"]);
            }
        }else{
            echo ResponseService::errorResponse(["error" => "Missing login info"]);
        }
    }else{
        echo ResponseService::errorResponse(["error" => "No data was provided"]);
    }
}

function registerUser(){
    $data = json_decode(file_get_contents("php://input") , true);
    if(isset($data)){
        if(isset($data["signupInfo"])){
            $signupInfo = $data["signupInfo"];
            if(isset($signupInfo["email"]) && isset($signupInfo["password"]) &&
                isset($signupInfo["firstName"]) && isset($signupInfo["lastName"]) &&
                isset($signupInfo["dateOfBirth"])
                ){
                try{
                    $inserted_id = UserServices::signup($signupInfo);
                    echo ResponseService::okResponse($inserted_id);
                }catch(Exception $ex){
                    echo ResponseService::errorResponse(["error" => "Server error ". $ex->getMessage()]);
                }
            }else{
                echo ResponseService::errorResponse(["error" => "Missing required feilds"]);
            }
        }else{
            echo ResponseService::errorResponse(["error" => "Missing signup info"]);
        }
    }else{
        echo ResponseService::errorResponse(["error" => "No data was provided"]);
    }
}


function getWeeklySummeries(){

}
