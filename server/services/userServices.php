<?php

require_once __DIR__ ."/../models/User.php";
require_once __DIR__."/../models/Entry_Details.php";
require_once __DIR__ ."/../logs/logMessage.php";
require_once __DIR__ ."/../database/db_connection.php";
// require_once __DIR__ ."/../hashing/hashPassword.php";

class UserServices{

    public static function login($loginInfo){

        global $conn;

        $email = $loginInfo["email"];
        $password = $loginInfo["password"];

        // check if user exists
        $user = User::findByEmail($conn , $email);
        if(!$user)
            throw new Exception("User not found");
        
        // check password
        $hashedPassword = hash("sha256" , $password);
        if($hashedPassword === $user["password"]){
            return $user;
        }else{
            throw new Exception("Wrong credentials");
        }
    }

    public static function signup($signupInfo){
        global $conn;

        $firstName = trim($signupInfo["firstName"]);
        $lastName = trim($signupInfo["lastName"]);
        $email = trim($signupInfo["email"]);
        $password = $signupInfo["password"];
        $birthDate = $signupInfo["birthDate"];

        // name check
        if(empty($firstName) || empty($lastName)){
            throw new Exception("First name & last name can't be empty");
        }

        if(empty($email)){
            throw new Exception("Email can't be empty");
        }

        // check if email already used
        $user = User::findByEmail($conn,$email);
        if($user){
            throw new Exception("Email already used");
        }

        // hash password
        $hashedPassword = hash("sha256" , $password);

        // check date of birth
       try{
            $birthDateObj = new DateTime($birthDate);
        }catch(Exception $e){
            throw new Exception("Invalid birth date format");
        }

        $now = new DateTime();

        if ($birthDateObj > $now) {
            throw new Exception("You are not born yet");
        }

        $newUserData = [
            "password" => $hashedPassword,
            "email" => $email,
            "firstName" => $firstName,
            "lastName" => $lastName,
            "birthdate" => $birthDate,
            "role_id" => 2 // user
        ];


        // register user
        $newUser = new User($newUserData);
        $inserted_id = $newUser->save($conn);
        return $inserted_id;
    }

    public static function getLogs($userId){
        global $conn;
        // check if user exists
        $user = User::findById($conn, $userId);
        if(!$user) throw new Exception("User not found");

        $logs = Entry::findAllByUserId($conn , $userId);
        if(!$logs || count($logs) == 0){
            throw new Exception("No records found for this user");
        }
        return $logs;
    }

    public static function deleteLog($logId){
        global $conn;

        $is_deleted = Entry::delete($conn , $logId);
        if(!$is_deleted) throw new Exception("failed to delete log");
    }

    public static function editLog($logId , $editData){
        global $conn;

        $is_edited = Entry::update($conn , $editData , $logId);
        if(!$is_edited) throw new Exception("failed to edit log");
    }

    public static function toggleAccount($userId , $toggle){
        global $conn;
        User::update($conn , ["activated" => $toggle] , $userId);
    }

    public static function deleteAccount($userId){
        global $conn;
        User::delete($conn , $userId);// CASCADE will delete all remaining records
    }
    
    public static function getLogDetails( $logId){
        global $conn;
        $logDetails = User::getLogDetails($conn, $logId);
        return $logDetails ? $logDetails : [];
    }

    public static function getAllUsers($userId){
        global $conn;
        // check if requester is admin
        $user = User::findById($conn , $userId);
        $user = $user->toArray();
        if($user["role_id"] !== 1){
            throw new Exception("Access denied");
        }
        // get all user
        $users = User::findAllNonAdminUsers($conn);
        if($users)
            return $users;
        else
            return [];
    }

    public static function updateLogDetails($entry_details_id , $updatedDetails){
        global $conn;
        EntryDetails::update($conn , $updatedDetails , $entry_details_id);
    }

}