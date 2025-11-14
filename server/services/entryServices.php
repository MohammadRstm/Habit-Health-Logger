<?php
require_once __DIR__ ."/../database/db_connection.php";
require_once __DIR__ ."/../models/Entry.php";
require_once __DIR__ ."/openAiServices/entryResponse.php";

class EntryServices{
    public static function registerEntry($userInfo, $freeTextEntry){
        global $conn;

        $entryResponse = getEntryResposne($freeTextEntry);
        if($entryResponse !== null){
            $newEntry = [
                "user_id" => $userInfo["id"],
                "rawText" => $freeTextEntry,
                "jsonResponse" => json_encode($entryResponse),
                "entryDate"=> new DateTime()
            ];
            return Entry::create($conn , $newEntry);
        }else{
            return null;
        }
    }


}