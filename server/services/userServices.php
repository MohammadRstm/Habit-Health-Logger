<?php

require_once __DIR__ ."/../models/User.php";
require_once __DIR__ ."/../database/db_connection.php";
// require_once __DIR__ ."/../hashing/hashPassword.php";

class UserServices{

    public static function login($loginInfo){

        global $conn;

        $email = $loginInfo["email"];
        $password = $loginInfo["password"];

        // check if user exists
        $user = User::find($conn , $email);
        if(!$user)
            throw new Exception("User not found");
        
        // check password
        $foundUser = $user->toArray();
        $hashedPassword = $loginInfo["password"];
        if($hashedPassword !== $foundUser["password"]){
            return $foundUser;
        }else{
            throw new Exception("Wrong credentials");
        }
    }

    public static function signup($signupInfo){
        global $conn;

        $firstName = trim($signupInfo["firstName"]);
        $lastName = trim($signupInfo["lastName"]);
        $email = $signupInfo["email"];
        $password = $signupInfo["password"];
        $birthDate = $signupInfo["birthDate"];

        // name check
        if(empty($firstName) || empty($lastName)){
            throw new Exception("First name & last name can't be empty");
        }

        // check if email already used
        $user = User::findByEmail($conn,$email);
        if($user){
            throw new Exception("Email already used");
        }

        // hash password
        $hasedPassword = hashPassword($password);

        // check date of birth
        if($birthDate > new DataTime(2025)){// akid 8alat bas in theory 
            throw new Exception("You are not born yet");// front end should prevent this
        }

        // register user
        $newUser = new User($signupInfo);
        $inserted_id = $newUser->save($conn);
        return $inserted_id;
    }

}