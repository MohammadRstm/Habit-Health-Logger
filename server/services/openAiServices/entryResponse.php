<?php
require_once __DIR__ ."/openaiConnection.php";
require_once __DIR__ ."/../../logs/logMessage.php";
require_once __DIR__ ."/../../utils/validateResponseStructure.php";
require_once __DIR__ ."/../../utils/validateEntryResponse.php";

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

    $valid = validateEntryResponse($schema , $decodedContent);
    if(!$valid){
        logMessage("Nu uh");
        return null;
    } 

    // passed all validations
    logMessage("VALID ENTRY RESPONSE | " . print_r($decodedContent, true));
    return $decodedContent;
}

function getEntryResposne($freeTextEntry){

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
    - When to comes to estimates (calories, alcohol) try your best to estimate it, most of the time users won't give you this info it's up to you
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
        // if($retry < 4){
        //     return getEntryResposne($freeTextEntry , $retry + 1);
        // }else{
        //     return null;
        // }
        return null;
    }  
}


// get immediate feedback
function validateImmediateResponse($response) {
    $decodedContent = validateResponseStructure($response);
    if ($decodedContent === null) {
        logMessage("INVALID CONTENT | RESPONSE NOT VALID JSON");
        return null;
    }

    $requiredKeys = ["feedBack", "rate"];

    // check if fields exist
    foreach ($requiredKeys as $key) {
        if (!array_key_exists($key, $decodedContent)) {
            logMessage("INVALID CONTENT | MISSING REQUIRED FIELD: $key | DATA: " . print_r($decodedContent, true));
            return null;
        }
    }

    // reject extra fields
    if (count($decodedContent) !== count($requiredKeys)) {
        logMessage("INVALID CONTENT | EXTRA FIELDS DETECTED | DATA: " . print_r($decodedContent, true));
        return null;
    }

    // type checks
    if (!is_string($decodedContent["feedBack"])) {
        logMessage("INVALID CONTENT | 'feedBack' MUST BE STRING | DATA: " . print_r($decodedContent, true));
        return null;
    }

    if (trim($decodedContent["feedBack"]) === "") {
        logMessage("INVALID CONTENT | 'feedBack' CANNOT BE EMPTY");
        return null;
    }

    if (!is_numeric($decodedContent["rate"])) {
        logMessage("INVALID CONTENT | 'rate' MUST BE NUMERIC | DATA: " . print_r($decodedContent, true));
        return null;
    }

    // check rate range constraint (0–10)
    $rate = floatval($decodedContent["rate"]);
    if ($rate < 0 || $rate > 10) {
        logMessage("INVALID CONTENT | 'rate' OUT OF RANGE (0-10). GIVEN: $rate");
        return null;
    }

    return $decodedContent;
}


function getImmediateFeedback($freeTextEntry ){
    $instruction =<<<EOD
    You are a STRICT and RULE-BOUND health reviewer. 
    You MUST analyze the user's text and return feedback ONLY in the EXACT JSON schema below.

    ABSOLUTE REQUIREMENTS (BREAKING ANY OF THESE = INVALID OUTPUT):
    - OUTPUT **ONLY** VALID JSON.
    - NO text before or after the JSON.
    - NO explanations, NO reasoning, NO markdown, NO commentary.
    - USE THE EXACT PROPERTY NAMES. Do NOT rename or reorder them.
    - JSON must be plain object with EXACT fields.

    -------------------------------------
    USER TEXT:
    "$freeTextEntry"
    -------------------------------------

    JSON SCHEMA (STRICT):
    {
        "feedBack": string,   // Professional health advice based ONLY on the user's text
        "rate": number        // A score from 0-10 based on how healthy the described habits are
    }

    VERY STRICT RULES:
    - "feedBack" MUST be a professional, medical-style summary based ONLY on the health habits mentioned.
    - focus on giving the user advice on how to better their lifestyle if necessary 
    - "rate" MUST be a number from 0 to 10 (integers OR decimals allowed).
    - If user habits seem healthy → give higher ratings. Poor habits → lower ratings.
    - DO NOT invent health data. ONLY use what is present in the text.
    - DO NOT include emojis, markdown, disclaimers, or conversational text.
    - ONLY return the raw JSON object. NOTHING else.

    Return ONLY the JSON object. No additional characters.
    EOD;

    $response = requestOpenAi($instruction);
    $decodedContent = validateImmediateResponse($response);
    if($decodedContent !== null){
        return $decodedContent;
    }else{
        // if($retry < 4){
        //     return getImmediateFeedback($freeTextEntry , $retry + 1);
        // }else{
        //     return null;
        // }
        return null;
    }
}

