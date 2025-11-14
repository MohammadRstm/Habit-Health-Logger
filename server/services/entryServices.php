<?php
require_once __DIR__ ."/../database/db_connection.php";
require_once __DIR__ ."/../models/Entry.php";
require_once __DIR__ ."/openAiServices/entryResponse.php";
require_once __DIR__ ."/../models/Entry_Details.php";

class EntryServices{
    public static function registerEntry($userInfo, $freeTextEntry){
        global $conn;

        $entryResponse = getEntryResposne($freeTextEntry);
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
            return [
                "insertedEntryDetailsId" => $inserted_entry_details_id,
                "insertedEntryId" => $inserted_entry_id
            ];
        }else{
            return null;
        }
    }


}