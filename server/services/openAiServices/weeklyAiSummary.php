<?php

require_once __DIR__ ."/openaiConnection.php";
require_once __DIR__ ."/../../logs/logMessage.php";
require_once __DIR__ ."/../../utils/validateEntryResponse.php";
require_once __DIR__ ."/../../utils/validateResponseStructure.php";

class WeeklyAiSummary{
    private static function validateWeeklySummary($response){
        $decodedContent = validateResponseStructure($response);
        if(!$decodedContent) return null;

        $schema = [
            "overallSummary" => "string",

            "sleep_duration_minutes" => ["number", "null"],
            "exercise_duration_minutes" => ["number", "null"],
            "exercise_types" => "string",
            "steps" => ["number", "null"],

            "meals_count" => ["number", "null"],
            "water_ml" => ["number", "null"],
            "estimated_calories" => ["number", "null"],

            "coffee_count" => ["number", "null"],
            "energy_drinks_count" => ["number", "null"],
            "caffeine_mg_estimate" => ["number", "null"],

            "mood" => ["string", "null"],
            "stress_level" => ["number", "null"],

            "screen_time_minutes" => ["number", "null"],
            "study_minutes" => ["number", "null"],
            "work_minutes" => ["number", "null"],
            "custom_habits" => "array",

            "alcohol_ml" => ["number", "null"],
            "cigarettes_count" => ["number", "null"]
        ];

        $responseKeys = array_keys($decodedContent);
        $expectedKeys = array_keys($schema);
        // check for fields missmatch
        if($responseKeys !== $expectedKeys){
            logMessage("INVALID WEEKLY SUMMARY | MISMATCHED KEYS: " . print_r($decodedContent, true));
            return null;
        }

        // validate each field
        foreach($schema as $field => $expectedType){
            $value = $decodedContent[$field];

            if(is_array($expectedType)){
                // null allowed? -> some fields can't be null
                if($value === null && in_array("null", $expectedType))
                    continue;

                if(in_array("number", $expectedType) && !is_numeric($value)){
                    logMessage("INVALID TYPE FOR $field | EXPECTED number OR null");
                    return null;
                }

                if(in_array("string", $expectedType) && !is_string($value)){
                    logMessage("INVALID TYPE FOR $field | EXPECTED string OR null");
                    return null;
                }

            } elseif($expectedType === "string"){
                if(!is_string($value)){
                    logMessage("INVALID TYPE FOR $field | EXPECTED string");
                    return null;
                }

            } elseif($expectedType === "number"){
                if(!is_numeric($value)){
                    logMessage("INVALID TYPE FOR $field | EXPECTED number");
                    return null;
                }

            }elseif($expectedType === "array"){
                if(!is_array($value)){
                    logMessage("INVALID TYPE FOR $field | EXPECTED array");
                    return null;
                }

                // Must be array of strings
                foreach($value as $item){
                    if(!is_string($item)){
                        logMessage("INVALID custom_habits ELEMENT | MUST BE STRING");
                        return null;
                    }
                }
            }
        }

        logMessage("VALID WEEKLY RESPONSE |". print_r($decodedContent, true));
        return $decodedContent;
    }

    public static function getWeeklySummary($currentWeekLogs){
        $formatedCurrentWeekLogs = json_encode($currentWeekLogs);
        if(!$formatedCurrentWeekLogs) throw new Exception("Current week logs can't be encoded into JSON");
        $instruction =<<<EOD
        You are a strict medical-grade health evaluator.

        I will provide you with a JSON array called "Week logs", which contains 7 days or less of the user's health-tracking data. Your task is to analyze all entries and generate a clean JSON OBJECT following the *exact schema provided*. You must compute averages, totals, most frequent values, and interpret the data to give a professional health summary.

        Week logs:
        $formatedCurrentWeekLogs

        Your response MUST strictly follow the EXACT JSON schema below:

        {
            "overallSummary": string,

            "sleep_duration_minutes": number or null,
            "exercise_duration_minutes": number or null,
            "exercise_types": string,
            "steps": number or null,

            "meals_count": number or null,
            "water_ml": number or null,
            "estimated_calories": number or null,  

            "coffee_count": number or null,
            "energy_drinks_count": number or null,
            "caffeine_mg_estimate": number or null,

            "mood": string or null,
            "stress_level": number or null,

            "screen_time_minutes": number or null,
            "study_minutes": number or null,
            "work_minutes": number or null,
            "custom_habits": array,

            "alcohol_ml": number or null,
            "cigarettes_count": number or null
        }

        estimated_calories MUST be the average of all given days

        STRICT RULES YOU MUST FOLLOW:
        - **Return ONLY the JSON object**. No explanations, no prefix text, no suffix text.
        - **Use the exact field names**. Do NOT add or remove fields.
        - **The structure must match EXACTLY** (ordering is optional, but names & types are mandatory).
        - **All numeric fields must be numbers only (no strings)**.
        - **If the logs do not contain a metric, return null for that field.**
        - **Ignore any metrics in the logs that are not part of the schema.**
        - **overallSummary must be a professional medical-grade evaluation and must not mention AI or logs processing.**
        EOD;

        $resposne = requestOpenAi($instruction);
        $decodedContent = static::validateWeeklySummary($resposne);
        if($decodedContent !== null){
            return $decodedContent;
        }else{
            throw new Exception("Failed to get AI summary for weekly logs");
        }
    }
}