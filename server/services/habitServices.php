<?php

require_once __DIR__ ."/../models/UserHabit.php";
require_once __DIR__ ."/../database/db_connection.php";
require_once __DIR__ ."/openAiServices/updateHabitsAiService.php";
require_once __DIR__ ."/../models/Habit.php";
require_once __DIR__ ."/../logs/logMessage.php";

class HabitServices{

    public static function updateHabits($userId , $entryDetails){
        global $conn;
        // fetch all habits of this user
        $activated_habits = UserHabit::findAllByUserId($conn , $userId);

        // update those habits according to entryDetails -- call open ai
        // returns a list of habit ids and how much points to add to each of them
        $to_be_updated_habits = UpdateHabitsAiService::updateHabits($activated_habits , $entryDetails);

        if(count($to_be_updated_habits) === 0) return [];
        
        // update every habit record of this user if the AI decided to award points
        foreach($to_be_updated_habits as $updates){
            $habitId = $updates["id"];
            $points = $updates["points"];

            if($points > 0){
                UserHabit::updateUserHabits($conn , $userId , $habitId , $points);
            }
        }

        return $to_be_updated_habits;
    }

    // get all habits added by a user
    public static function getUserHabits($userId){
        global $conn;

        $userHabits = UserHabit::findAllByUserId($conn , $userId);
        if(count($userHabits) === 0) return [];

        return $userHabits;
    }

    // get ones that are not added 
    public static function getUnaddedHabits($userId){
        global $conn;

        $habits = UserHabit::findAllUnadded($conn , $userId);
        if(count($habits) === 0) return [];
        return $habits;
    }

    public static function addHabits($userId , $habitIds){
        global $conn;

        foreach($habitIds as $habitId){
            UserHabit::create($conn , ["user_id" => $userId , "habit_id" => $habitId , "points" => 0, "activated" => 1]);
        }
        return true;
    }

    public static function activateHabit($userId , $habitId){
        global $conn;
        UserHabit::toggleHabit($conn , $userId , $habitId , 1);
    }

    public static function deactivateHabits($userId , $habitId){
        global $conn;
        UserHabit::toggleHabit($conn , $userId , $habitId , 0);
    }

    public static function deleteHabit($userId , $habitId){
        global $conn;
        UserHabit::deleteUserHabit($conn , $userId , $habitId);
    }


}