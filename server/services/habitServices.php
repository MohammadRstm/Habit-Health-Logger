<?php

require_once __DIR__ ."/../models/UserHabit.php";
require_once __DIR__ ."/../database/db_connection.php";
require_once __DIR__ ."/openAiServices/updateHabitsAiService.php";
require_once __DIR__ ."/../models/Habit.php";

class HabitServices{

    public static function updateHabits($userId , $entryDetails){
        global $conn;
        // fetch all activated habits of this user
        $activated_habits = UserHabit::findAllByUserId($conn , $userId);

        // update those habits according to entryDetails -- call open ai
        // returns a list of habit ids and how much points to add to each of them
        $to_be_updated_habits = UpdateHabitsAiService::updateHabits($activated_habits , $entryDetails);

        if(count($to_be_updated_habits) === 0) return null;
        
        foreach($to_be_updated_habits as $updates){
            $habitId = $updates["id"];
            $points = $updates["points"];

            if($points > 0){
                UserHabit::updateUserHabits($conn , $userId , $habitId , $points);
            }
        }

        return true;// everything went fine
    }

    public static function getUserHabits($userId){
        global $conn;

        $userHabits = UserHabit::findAllByUserId($conn , $userId);
        if(!$userHabits) throw new Exception("MySQL error");

        return $userHabits;
    }
}