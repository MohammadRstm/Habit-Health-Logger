<?php
require_once __DIR__ ."/../database/db_connection.php";
require_once __DIR__ ."/../models/Entry.php";
require_once __DIR__ ."/openAiServices/entryResponse.php";
require_once __DIR__ ."/../models/Entry_Details.php";

class EntryServices{
    public static function registerEntry($userInfo, $freeTextEntry){
        global $conn;

        $entryResponse = getEntryResposne($freeTextEntry);// from openAi services
        if($entryResponse !== null){
            // insert entry details record
            $inserted_entry_details_id = EntryDetails::create($conn , $entryResponse);
            // isnert entery record 
            $newEntry = [
                "user_id" => $userInfo["id"],
                "rawText" => $freeTextEntry,
                "entry_details_id" => $inserted_entry_details_id,
                "entryDate"=>(new DateTime())->format('Y-m-d')
            ];
            $inserted_entry_id = Entry::create($conn , $newEntry);
            // get immediate response to show for user
            $immediateResponse = getImmdediateFeedback($freeTextEntry);
            if($immediateResponse == null) throw new Exception("Failed to get immediate feed back");
            return [
                "insertedEntryDetailsId" => $inserted_entry_details_id,
                "insertedEntryId" => $inserted_entry_id,
                "immediateFeedBack" => $immediateResponse
            ];
        }else{
            return null;
        }
    }


}