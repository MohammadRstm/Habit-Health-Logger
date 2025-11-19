<?php
// db imports
require_once __DIR__ ."/../database/db_connection.php";
require_once __DIR__ ."/../models/Entry.php";
require_once __DIR__ ."/../models/User.php";
require_once __DIR__ ."/../models/Entry_Details.php";

// Services :

// openAi services
require_once __DIR__ ."/openAiServices/entryAiResponse.php";
require_once __DIR__ ."/openAiServices/weeklyAiSummary.php";
// other services
require_once __DIR__ ."/../services/entryServices.php";
require_once __DIR__."/../services/habitServices.php";

// utils
require_once __DIR__."/../utils/userExists.php";

class EntryServices{

    public static function processEntry($freeTextEntry , $userId){
        global $conn;

        if(trim($freeTextEntry) === "")
            throw new Exception("Free Text is empty");

        checkIfUserExists($userId);

        // get ai's summary
        $immediateResponse = EntryAiResponse::getAiFeedback($freeTextEntry);
        if(!$immediateResponse) throw new Exception("Failed to get immediate feed back");

        $savedData = static::saveEntry($userId , $freeTextEntry , $conn);

        return[
            "immediateFeedBack" => $immediateResponse,
            "savedData" => $savedData
        ];
    }

    private static function saveEntry($userId , $freeTextEntry , $conn){
        // creates records for both Entry and Entry_Details tables
        $entryResponse = static::registerEntry($userId , $freeTextEntry);
        if(!$entryResponse) throw new Exception("Failed to register entries");

        $toBeUpdatedHabits = static::updateHabit($userId, $entryResponse["entryDetails"] , $conn);

        return [
            "entryDetails" => $entryResponse["entryDetails"],
            "habits" => $toBeUpdatedHabits
        ];
    }

    private static function updateHabit($userId , $entryDetails , $conn){
        
        $toBeUpdatedHabits = HabitServices::updateHabits($userId , $entryDetails);
        if($toBeUpdatedHabits === false) throw new Exception("Failed to update habits");

        // get habit names
        $habitsWithPoints = [];
        foreach($toBeUpdatedHabits as $habit){
            $habitObj = Habit::findById($conn , $habit["id"]);
            if($habitObj){
                $habitArray = $habitObj->toArray();
                $habitArray["points"] = $habit["points"];
                $habitsWithPoints[] = $habitArray;
            }
        }

        return  $habitsWithPoints;
    }

    private static function registerEntry($userId, $freeTextEntry , $fromUpdate = null){
        global $conn;

        // get AI summary for entry details & save in DB
        $savedData = static::processEntryDetails($conn , $freeTextEntry);

        // create entry record 
        $newEntry = [
            "user_id" => $userId,
            "raw_text" => $freeTextEntry,
            "entry_details_id" => $savedData["insertedEntryDetailsId"],
            "entry_date"=>(new DateTime())->format('Y-m-d')
        ];

        // this function can be called when we are creating a new record , or when we are updating one. We call it in update to take advantage of creating a new entry details record and calling the ai to get a response)
        if(!$fromUpdate){
            $inserted_entry_id = Entry::create($conn , $newEntry);
            if(!$inserted_entry_id) throw new Exception("Failed to insert entry record");
        }

        return [
            "insertedEntryId" => $inserted_entry_id ?? null,
            "entryDetails" => $savedData["entryDetails"]
        ]; 
    }

    private static function processEntryDetails($conn , $freeTextEntry){

        // fetch ai review
        $entryAiResponse = EntryAiResponse::getEntryResponse($freeTextEntry);
        if(!$entryAiResponse)  throw new Exception("Failed to get Ai's review");

        // insert entry details record
        $inserted_id = static::saveEntryDetails($conn , $entryAiResponse);

        return [
            "insertedEntryDetailsId" => $inserted_id,
            "entryDetails" => $entryAiResponse
        ];
    }

    private static function saveEntryDetails($conn , $entryAiResponse){

        // parse arrays into json
        $entryAiResponse["food_items"] = json_encode($entryAiResponse["food_items"]);
        $entryAiResponse["custom_habits"] = json_encode($entryAiResponse["custom_habits"]);

        // create entry details record
        $inserted_entry_details_id = EntryDetails::create($conn , $entryAiResponse);
        if(!$inserted_entry_details_id) throw new Exception("Failed to insert entry details record");

        return $inserted_entry_details_id;
    }

    public static function getWeeklySummary($userId){
        global $conn;

        // check if user exist
        checkIfUserExists($userId);

        // get all user logs from the current day till last monday (current week logs) if no logs yet returns []
        $currentWeekLogs = Entry::getWeeklyLogs($conn , $userId);

        // pass logs to ai for a summary
        $weeklySummary = WeeklyAiSummary::getWeeklySummary($currentWeekLogs);

        return $weeklySummary;
    }

    public static function getUserLogs($userId){
        global $conn;

        checkIfUserExists($userId);

        $userLogs = Entry::getAllLogsByUserId($conn , $userId);
        return $userLogs;
    }

    public static function deleteUserLog($entryId){
        global $conn;

        // delete FK presence
        EntryDetails::deleteByEntryId($conn , $entryId);

        // delete actual entry
        Entry::delete($conn , $entryId);
    }

    public static function updateUserLog($userId , $entryId , $rawText){
        global $conn;

        // delete previous entry details
        EntryDetails::deleteByEntryId($conn , $entryId);

        // we need to call the ai again to create a new entry detail for the new raw text
        $entryResponse = self::registerEntry($userId , $rawText , true);

        // update current entry
        Entry::update($conn , ["raw_text" => $rawText , "entry_details_id" => $entryResponse["insertedEntryDetailsId"]] , $entryId);

        // update tracked habit
        HabitServices::updateHabits($userId , $entryResponse["entryDetails"]);
    }
}