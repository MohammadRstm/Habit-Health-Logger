<?php

require_once __DIR__ ."/openaiConnection.php";
require_once __DIR__ ."/../../logs/logMessage.php";
require_once __DIR__ ."/../../utils/validateEntryResponse.php";
require_once __DIR__ ."/../../utils/validateResponseStructure.php";

function validateWeeklySummary($response){
    $decodedContent = validateResponseStructure($response);
    if(!$decodedContent) return null;

    $schema = [
        "sleep_duration_minutes" => "number",

        "exercise_duration_minutes" => "number",
        "exercise_type" => "string",
        "steps" => "number",

        "meals_count" => "number",
        "water_ml" => "number",
        "estimated_calories" => "number",

        "coffee_count" => "number",
        "energy_drinks_count" => "number",
        "caffeine_mg_estimate" => "number",

        "mood" => "string",
        "stress_level" => "number",
        "notes" => "string",

        "screen_time_minutes" => "number",
        "study_minutes" => "number",
        "work_minutes" => "number",
        "custom_habits" => "array",

        "alcohol_ml" => "number",
        "cigarettes_count" => "number"
    ];

    $valid = validateEntryResponse($schema , $decodedContent);
    if(!$valid) return null;

    logMessage("VALID WEEKLY RESPONSE |". print_r($decodedContent , true));
    return $decodedContent;
}

function getWeeklySummary($currentWeekLogs , $retry = 0){
    $formatedCurrentWeekLogs = print_r($currentWeekLogs , true);
    $instruction =<<<EOD
    I will give you user logs of his health logger. Go through the logs, scan the data and come up with a proffessional health based summary(overall summary).
    You have to provide the following json schema.
    Week logs :
    $formatedCurrentWeekLogs
    Json Schema:
    {
        "overallSummary" : "your professional feedback based on health requirements : string",
        "sleep_duration_minutes": null or number (avg),

        "exercise_duration_minutes": null or number  (avg),
        "exercise_types": null or list of strings [],
        "steps": null or number (total number),

        "meals_count": null or number (total number),
        "water_ml": null or number (avg),
        "estimated_calories": null or number (avg),

        "coffee_count": null or number (total number),
        "energy_drinks_count": null or number (total number),
        "caffeine_mg_estimate": null or number (avg),

        "mood": null or string (overall mood),
        "stress_level": null or number (avg),

        "screen_time_minutes": null or number (total number),
        "study_minutes": null or number (total number),
        "work_minutes": null or number (total number),
        "custom_habits": array of strings [],

        "alcohol_ml": null or number (avg),
        "cigarettes_count": null or number (total number)
    }

    Rules:
    - You must return the exact json schema , no additions or deletions
    - You must only return the json schema, no extra text/explanation/formatting
    - Metrics that are found in the logs and not found in the json schema that I provided must be ignored
    EOD;

    $resposne = requestOpenAi($instruction);
    $decodedContent = validateWeeklySummary($resposne);
    if($decodedContent !== null){
        return $decodedContent;
    }else{
        if($retry < 4){
            return getWeeklySummary($currentWeekLogs , $retry + 1);
        }else{
            return null;
        }
    }
}