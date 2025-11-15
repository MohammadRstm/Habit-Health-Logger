<?php
require_once __DIR__ ."/openaiConnection.php";
require_once __DIR__ ."/../../logs/logMessage.php";

function validateResponseStructure($response){
    $responseData = json_decode($response, true);
    if (!$responseData || !isset($responseData["choices"][0]["message"]["content"])) {
        logMessage("INVALID API RESPONSE FORMAT | $response");
        return null;
    }

    $content = trim($responseData["choices"][0]["message"]["content"]);
    logMessage("RAW CONTENT | $content");

    $decodedContent = json_decode($content, true);
    if (!is_array($decodedContent)) {
        logMessage("AI RESPONSE IS NOT VALID JSON | $content");
        return null;
    }
    return $decodedContent;
}

function validEntryResponse($response){
    $decodedContent = validateResponseStructure($response);
    if($decodedContent == null) return null;
    $schema = [
        "sleep_duration_minutes" => "number",

        "exercise_duration_minutes" => "number",
        "exercise_type" => "string",
        "steps" => "number",

        "meals_count" => "number",
        "water_ml" => "number",
        "estimated_calories" => "number",
        "food_items" => "array",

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

    // check if key fields exist
    foreach ($schema as $key => $expectedType) {
        if (!array_key_exists($key, $decodedContent)) {
            logMessage("MISSING KEY IN AI RESPONSE: $key");
            return null;
        }
    }

    // check type validity
    foreach ($schema as $key => $expectedType) {
        $val = $decodedContent[$key];

        if ($val === null) {
            continue; // null is allowed for all
        }

        switch ($expectedType) {
            case "number":
                if (!is_numeric($val)) {
                    logMessage("INVALID TYPE FOR '$key'. Expected number or null. Got: " . gettype($val));
                    return null;
                }
                break;

            case "string":
                if (!is_string($val)) {
                    logMessage("INVALID TYPE FOR '$key'. Expected string or null. Got: " . gettype($val));
                    return null;
                }
                break;

            case "array":
                if (!is_array($val)) {
                    logMessage("INVALID TYPE FOR '$key'. Expected array or null. Got: " . gettype($val));
                    return null;
                }
                break;
        }
    }

    // passed all validations
    logMessage("VALID ENTRY RESPONSE | " . print_r($decodedContent, true));
    return $decodedContent;
}

function getEntryResposne($freeTextEntry , $retry = 0){

    $instruction = <<<EOD
    You are a strict health data parser. Your ONLY task is to extract health and habit metrics from the user's text and return a JSON object that matches the following schema exactly.

    User text:
    "$freeTextEntry"

    Return ONLY valid JSON. No explanation, no notes, no extra fields.

    JSON Schema:
    {
    "sleep_duration_minutes": null or number,

    "exercise_duration_minutes": null or number,
    "exercise_type": null or string,
    "steps": null or number,

    "meals_count": null or number,
    "water_ml": null or number,
    "estimated_calories": null or number,
    "food_items": array of strings [],

    "coffee_count": null or number,
    "energy_drinks_count": null or number,
    "caffeine_mg_estimate": null or number,

    "mood": null or string,
    "stress_level": null or number,
    "notes": null or string,

    "screen_time_minutes": null or number,
    "study_minutes": null or number,
    "work_minutes": null or number,
    "custom_habits": array of strings [],

    "alcohol_ml": null or number,
    "cigarettes_count": null or number
    }

    Rules:
    - If a field is not mentioned in the text, return null (or empty array for lists).
    - Convert all durations to minutes.
    - Convert sleep start/end references into total sleep minutes if possible.
    - Convert units: 1 cup of coffee = 90mg caffeine (approx).
    - Extract as many structured metrics as possible.
    - Do NOT return any text outside the JSON.
    - The JSON must match the schema exactly.
    EOD;


    $response = requestOpenAi($instruction);
    $decodedContent = validEntryResponse($response);
    if($decodedContent !== null){
        return $decodedContent;
    }else{
        // best effort
        if($retry < 4){
            return getEntryResposne($freeTextEntry , $retry + 1);
        }else{
            return null;
        }
    }  
}


// get immediate feedback

function validateImmediateResponse($response){
    $decodedContent = validateResponseStructure($response);
    if($decodedContent == null) return null;

    if(!isset($decodedContent["feedBack"]) || !isset($decodedContent["rate"])){
        logMessage("INVALID CONTENT | MISSING REQUIRED FEILDS : ". print_r($decodedContent));
        return null;
    }
    if(!is_string($decodedContent["feedBack"]) || !is_numeric($decodedContent["rate"])){
        logMessage("INVALID CONTENT | INCORRECT DATA TYPES : ". print_r($decodedContent));
        return null;
    }
    
    return $decodedContent;

}

function getImmdediateFeedback($freeTextEntry , $retry = 0){
    $instruction =<<<EOD
    You are a strict health reviewer.I'm going to give you a text, you have to read it carefully and give me a feedback in the form of the following JSON schema.
    Your feedback must be based on the health metrics the user provided, give your opinion on what the user can improve advising them for better health.
    Also give your rating, if you think the user that sent the text is doing good give them a high rating and vice versa (Must be out of 10)
    Text:
    $freeTextEntry
    JSON Shcema
    {
        "feedBack" : string,
        "rate" : number
    }
    Rules :
    - Don't give anything other than the required json schema (no explanation or extra formatting)
    - You must return the exact json schema
    - Give a proffessional feedback as if you are a doctor and the user is the patient
    - You can search the web for things you are not sure about to give accurate rating and feedback
    EOD;

    $response = requestOpenAi($instruction);
    $decodedContent = validateImmediateResponse($response);
    if($decodedContent !== null){
        return $decodedContent;
    }else{
        if($retry < 4){
            return getImmdediateFeedback($freeTextEntry , $retry + 1);
        }else{
            return null;
        }
    }
}
