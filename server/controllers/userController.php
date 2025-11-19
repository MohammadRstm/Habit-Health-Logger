<?php
require_once __DIR__ ."/../services/openAiServices/entryResponse.php";
require_once __DIR__ ."/../services/userServices.php";
require_once __DIR__ ."/../services/responseService.php";

class UserController{


public static function login(){
    $data = json_decode(file_get_contents("php://input") , true);
    if($data){
        if(isset($data["loginInfo"])){
            $loginInfo = $data["loginInfo"];
            if(isset($loginInfo["email"]) && isset($loginInfo["password"])){
                try{
                    $userInfo = UserServices::login($loginInfo);
                    echo ResponseService::okResponse($userInfo);// used as a token
                }catch(Exception $ex){
                    echo ResponseService::errorResponse(["message" => "Server error ". $ex->getMessage()]);
                }
            }else{
                echo ResponseService::errorResponse(["message" => "Missing email or password"]);
            }
        }else{
            echo ResponseService::errorResponse(["message" => "Missing login info"]);
        }
    }else{
        echo ResponseService::errorResponse(["message" => "No data was provided"]);
    }
}

public static function registerUser(){
    $data = json_decode(file_get_contents("php://input") , true);
    if($data){
        if(isset($data["signupInfo"])){   
            $signupInfo = $data["signupInfo"];
            if(isset($signupInfo["email"]) && isset($signupInfo["password"]) &&
                isset($signupInfo["firstName"]) && isset($signupInfo["lastName"]) &&
                isset($signupInfo["birthDate"])
                ){
                try{
                    $inserted_id = UserServices::signup($signupInfo);
                    echo ResponseService::okResponse($inserted_id);
                }catch(Exception $ex){
                    echo ResponseService::errorResponse(["message" => "Server error ". $ex->getMessage()]);
                }
            }else{
                echo ResponseService::errorResponse(["message" => "Missing required feilds"]);
            }
        }else{
            echo ResponseService::errorResponse(["message" => "Missing signup info"]);
        }
    }else{
        echo ResponseService::errorResponse(["message" => "No data was provided"]);
    }
}

public static function getLogs($userId){
    if(!$userId){
        echo ResponseService::errorResponse(["message" => "Missing arguments : user id not provided"] , 402);
        return;
    }
    try{
        $logs = UserServices::getLogs($userId);
        echo ResponseService::okResponse($logs);
    }catch(Exception $ex){
        echo ResponseService::errorResponse(["message" =>"Server error ". $ex->getMessage()]);
    }
}

public static function deleteLog($logId){
    if(!$logId){
        echo ResponseService::errorResponse(["message" => "Missing arguments : log id not provided"]);
        return;
    }
    try{
        UserServices::deleteLog($logId);
        echo ResponseService::okResponse(["message" => "Log deleted successfuly"]);
    }catch(Exception $ex){
        echo ResponseService::errorResponse(["message"=>"Server error ". $ex->getMessage()]);
    }
}

public static function editLog($logId){
    $data = json_decode(file_get_contents("php://input") , true);
    if(!$logId || !$data){
        echo ResponseService::errorResponse(["message" => "Missing arguments"]);
        return;
    }
    if(!isset($data["editData"])){
        echo ResponseService::errorResponse(["message" => "Edit data not provided"]);
        return;
    }
    $editData = $data["editData"];
    try{
        UserServices::editLog($logId , $editData);
        echo ResponseService::okResponse(["message" => "Log edited successfuly"]);
    }catch(Exception $ex){
        echo ResponseService::errorResponse(["message" => "Server error". $ex->getMessage()]);
    }
}

public static function toggleUserAccount($userId , $toggle){
    if(!isset($userId) || !isset($toggle)){
        echo ResponseService::errorResponse(["message" => "Missing arguments"] , 402);
        return;
    }
    try{
        UserServices::toggleAccount($userId , $toggle);
        echo ResponseService::okResponse(["message" => "activated Account"]);
    }catch(Exception $ex){
        echo ResponseService::errorResponse(["message" => "Server error". $ex->getMessage()]);
    }
}

public static function deleteUserAccount($userId){
    if(!$userId){
        echo ResponseService::errorResponse(["message" => "Missing arguments : user id not provided"] , 402);
        return;
    }
    try{
        UserServices::deleteAccount($userId);
        echo ResponseService::okResponse(["message" => "deleted Account"]);
    }catch(Exception $ex){
        echo ResponseService::errorResponse(["message" => "Server error". $ex->getMessage()]);
    }
}

public static function getAllUsers($userId){
    if(!$userId){
        echo ResponseService::errorResponse(["message" => "Missing arguments : user id not provided"] , 402);
        return;
    }
    try{
        $users = UserServices::getAllUsers($userId);
        echo ResponseService::okResponse($users);
    }catch(Exception $ex){
        echo ResponseService::errorResponse(["message" => "Server error". $ex->getMessage()]);
    }
}

public static function getReviewDetails($logId){
    if(!$logId){
        echo ResponseService::errorResponse(["message" => "Missing arguments : user id or log id provided"] , 402);
        return;
    }
    try{
        $logDetails = UserServices::getLogDetails( $logId);
        echo ResponseService::okResponse($logDetails);
    }catch(Exception $ex){
        echo ResponseService::errorResponse(["message" => "Server error". $ex->getMessage()]);
    }
}

public static function updateLogDetails($entry_details){
    $data = json_decode(file_get_contents("php://input") , true);
    if(!$entry_details || !$data){
        echo ResponseService::errorResponse(["message" => "Missing arguments"]);
        return;
    }
    if(!isset($data["updatedReview"])){
        echo ResponseService::errorResponse(payload: ["message" => "Missing reuired fields"]);
        return;
    }
    try{
        UserServices::updateLogDetails( $entry_details , $data["updatedReview"]); 
        echo ResponseService::okResponse(["message" => "Entry Details updated"]);
    }catch(Exception $ex){
        echo ResponseService::errorResponse(["message" => "Server error". $ex->getMessage()]);
    }
}


}