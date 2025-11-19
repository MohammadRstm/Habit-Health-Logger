<?php
require_once __DIR__ ."/../database/db_connection.php";
require_once __DIR__ ."/../models/Entry.php";
require_once __DIR__ ."/../models/User.php";
require_once __DIR__ ."/openAiServices/entryResponse.php";
require_once __DIR__ ."/openAiServices/weeklySummary.php";
require_once __DIR__ ."/../models/Entry_Details.php";
require_once __DIR__ ."/../services/entryServices.php";
require_once __DIR__."/../services/habitServices.php";

class EntryServices{
    public static function registerEntry($userId, $freeTextEntry , $fromUpdate = null){
        global $conn;

        $entryResponse = getEntryResposne($freeTextEntry);// from openAi services
        if($entryResponse !== null){
            // insert entry details record

            $entryResponse["food_items"] = json_encode($entryResponse["food_items"]);
            $entryResponse["custom_habits"] = json_encode($entryResponse["custom_habits"]);
            $inserted_entry_details_id = EntryDetails::create($conn , $entryResponse);

            if(!$inserted_entry_details_id) throw new Exception("Failed to insert entry details record");
            // insert entery record 
            $newEntry = [
                "user_id" => $userId,
                "raw_text" => $freeTextEntry,
                "entry_details_id" => $inserted_entry_details_id,
                "entry_date"=>(new DateTime())->format('Y-m-d')
            ];
            if(!$fromUpdate){
                $inserted_entry_id = Entry::create($conn , $newEntry);
                if(!$inserted_entry_id) throw new Exception("Failed to insert entry record");
            }

            return [
                "insertedEntryDetailsId" => $inserted_entry_details_id,
                "insertedEntryId" => $inserted_entry_id,
                "entryDetails" => $entryResponse
            ];
        }else{
            throw new Exception("Failed to get Ai's review");
        }
    }

    public static function getFeedBack($freeTextEntry){
        $immediateResponse = getImmediateFeedback($freeTextEntry);
        if($immediateResponse == null) throw new Exception("Failed to get immediate feed back");

        return[
            "immediateFeedBack" => $immediateResponse
        ];
    }

    public static function getWeeklySummary($userId){
        global $conn;

        // check if user exist
        $user = User::findById($conn, $userId);
        if(!$user) throw new Exception("User doesn't exist");

        // get all user logs from the current day till last monday (current week logs)
        $curretnWeekLogs = Entry::getWeeklyLogs($conn , $userId);
        if(count($curretnWeekLogs) === 0 ){
            return [];
        } 
        // pass logs to ai for a summary
        $weeklySummary = getWeeklySummary($curretnWeekLogs);// from open ai services

        return $weeklySummary;
    }

    public static function getUserLogs($userId){
        global $conn;
        $userLogs = Entry::getAllLogsByUserId($conn , $userId);
        return $userLogs;
    }

    public static function delteUserLog($entryId){
        global $conn;
        EntryDetails::deleteByEntryId($conn , $entryId);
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