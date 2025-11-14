<?php
require_once __DIR__ ."/openaiConnection.php";
require_once __DIR__ ."/../../logs/logMessage.php";

function validEntryResponse($response){
    $responseData = json_decode($response , true);
    if(!$responseData){
        logMessage("INVALID API RESPONSE FORMAT | $responseData");
        return null;
    }

    $content = $responseData["choices"][0]["message"]["content"];
    logMessage("RAW CONTENT | $content");

    $decodedContent = json_decode($content , true);
    if(!$decodedContent){
        logMessage("INVALID RESPONSE CONTENT | $decodedContent");
        return null;
    }

    if(!is_array($decodedContent)){
        logMessage("RESPONSE CONTENT NOT DECODABLE | $decodedContent");
        return null;
    }
    logMessage("RESPONSE CONTENT VALID | " . print_r($decodedContent));
    return $decodedContent;
} 
function getEntryResposne($freeTextEntry , $retry = 0){

    $instruction = <<<EOD
    You are a strict health reviewer. Your only job is to read the follwing text carefully
    and provide a JSON response with the all health related information you find in the text.
    Text :
    $freeTextEntry
    Response example:
    {
        "walked" : "25min",
        "caffeine" : "3 cups of coffee",
        "sleep" : "12hrs",
        ...
    }
    Make sure to gather health related information as much as possible and structure them in a JSON object.
    Don't add any extra explanation or formating, just return the a JSON object.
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
