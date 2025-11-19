<?php
// SERVICES :

// OPEN AI SERVICES
require_once __DIR__ ."/../services/openAiServices/entryAiResponse.php";

// OTHER SERVICES
require_once __DIR__ ."/../services/userServices.php";
require_once __DIR__ ."/../services/responseService.php";

// UTILS
require_once __DIR__ ."/../utils/getBodyData.php";
require_once __DIR__ ."/../logs/logMessage.php";


class UserController{

public static function login(){
    $data = getBodyData();

    if(!isset($data["loginInfo"])){
        ResponseService::errorResponse("Missing login info" , 400);
    }
    $loginInfo = $data["loginInfo"];

    if(!isset($logindnfo["email"]) && !isset($loginInfo["password"])){
        ResponseService::errorResponse("Missing email or password" , 400);
    }
    
    try{
        $userInfo = UserServices::login($loginInfo);
        ResponseService::okResponse($userInfo);
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | LOGIN | ". $ex->getMessage());
        ResponseService::errorResponse("Failed to login user, " .$ex->getMessage());
    }
         
}

public static function registerUser(){
    $data = getBodyData();

    if(!isset($data["signupInfo"])){
        ResponseService::errorResponse("Missing signup info" , 400);
    }
    $signupInfo = $data["signupInfo"];

    if(!isset($signupInfo["email"]) || !isset($signupInfo["password"]) ||
       !isset($signupInfo["firstName"]) || !isset($signupInfo["lastName"]) ||
       !isset($signupInfo["birthDate"])){
        ResponseService::errorResponse("Missing required feilds" , 400);
    }
     
    try{
        $inserted_id = UserServices::signup($signupInfo);
        ResponseService::okResponse($inserted_id);
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | REGISTER USER | ". $ex->getMessage());
        ResponseService::errorResponse("Failed to signup user");
    }        
}


public static function getLogs($userId){
    if(!$userId){
        ResponseService::errorResponse("Missing arguments : user id not provided", 400);
    }
    try{
        $logs = UserServices::getLogs($userId);
        ResponseService::okResponse($logs);
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | GET USER LOGS | ". $ex->getMessage());
        ResponseService::errorResponse("Failed to get user logs");
    }
}

public static function deleteLog($logId){
    if(!$logId){
        ResponseService::errorResponse("Missing arguments : log id not provided" , 400);
    }
    try{
        UserServices::deleteLog($logId);
        ResponseService::okResponse();
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | DELETE USER LOG | ". $ex->getMessage());
        ResponseService::errorResponse("Failed to delete user log ");
    }
}

public static function editLog($logId){

    if(!$logId){
        ResponseService::errorResponse("Missing logid argument" , 400);
    }

    $data = getBodyData();
    if(!isset($data["editData"])){
        ResponseService::errorResponse("Edit data not provided" , 400);
    }
    $editData = $data["editData"];

    try{
        UserServices::editLog($logId , $editData);
        ResponseService::okResponse();
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | EDIT USER LOGS | ". $ex->getMessage());
        ResponseService::errorResponse("Failed to edit user log");
    }
}

public static function toggleUserAccount($userId , $toggle){
    if(!isset($userId) || !isset($toggle)){
        ResponseService::errorResponse("Missing arguments" , 400);
    }
    try{
        UserServices::toggleAccount($userId , $toggle);
        ResponseService::okResponse();
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | TOGGLE USER ACCOUNT | ". $ex->getMessage());
        ResponseService::errorResponse("Failed to toggle user's account");
    }
}

public static function deleteUserAccount($userId){
    if(!$userId){
        ResponseService::errorResponse("Missing arguments : user id not provided" , 400);
    }
    try{
        UserServices::deleteAccount($userId);
        ResponseService::okResponse();
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | DELETE USER ACCOUNT | ". $ex->getMessage());        
        ResponseService::errorResponse("Failed to delete user's account");
    }
}

public static function getAllUsers($userId){
    if(!$userId){
        ResponseService::errorResponse("Missing arguments : user id not provided" , 400);
    }
    try{
        $users = UserServices::getAllUsers($userId);
        ResponseService::okResponse($users);
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | GET ALL USERS | ". $ex->getMessage());
        ResponseService::errorResponse("Failed to get all users");
    }
}

public static function getReviewDetails($logId){
    if(!$logId){
        ResponseService::errorResponse("Missing arguments : user id or log id provided" , 400);
    }
    try{
        $logDetails = UserServices::getLogDetails( $logId);
        ResponseService::okResponse($logDetails);
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | GET REVIEW DETAILS | ". $ex->getMessage());
        ResponseService::errorResponse("Failed to get review details");
    }
}

public static function updateLogDetails($entry_details){
    
    if(!$entry_details){
        ResponseService::errorResponse("Missing arguments : entry details not provided" , 400);
    }

    $data = getBodyData();
    if(!isset($data["updatedReview"])){
        ResponseService::errorResponse("Missing updared Review field" , 400);
    }
    try{
        UserServices::updateLogDetails( $entry_details , $data["updatedReview"]); 
        ResponseService::okResponse();
    }catch(Exception $ex){
        logMessage("USER CONTROLLER | UPDATE LOG DETAILS | ". $ex->getMessage());
        ResponseService::errorResponse("Failed to update user's log ");
    }
}
}