<?php

require_once __DIR__ ."/openaiConnection.php";
require_once __DIR__ ."/../../utils/validateResponseStructure.php";
require_once __DIR__ ."/../../logs/logMessage.php";


class UpdateHabitsAiService{

    private  static function validateHabitOutput($jsonOutput, $habits){
        $decodedContent = validateResponseStructure($jsonOutput);
        if(!$decodedContent) return ["valid" => false , "error" => "Response structure error"];

        if (!is_array($decodedContent)) {
            return ["valid" => false, "error" => "Response is not valid JSON or not an array."];
        }

        $validHabitIds = array_map(fn($h) => (int)$h["id"], $habits);

        foreach ($decodedContent as $item) {

            if (!is_array($item)) {
                return ["valid" => false, "error" => "Each item must be an object."];
            }

            if (!isset($item["id"]) || !isset($item["points"])) {
                return ["valid" => false, "error" => "Each item must contain 'id' and 'points'."];
            }

            if (!in_array((int)$item["id"], $validHabitIds)) {
                return ["valid" => false, "error" => "Invalid habit id: {$item["id"]}"];
            }

            if (!is_int($item["points"]) || $item["points"] < 1 || $item["points"] > 5) {
                return ["valid" => false, "error" => "Points must be an integer between 1 and 5."];
            }
        }

        return ["valid" => true, "error" => null , "content" => $decodedContent];
    }


    public static function updateHabits($habits , $entryDetails){

        $parsedEnryDetails = json_encode($entryDetails);
        $parsedHabits = json_encode($habits);

        $instruction = <<<EOD
        You are given:

        1. **Entry Details** (user activity information)
        2. **Habits** (a list of user habits, each with an id and name)

        Your task:
        Determine which habits are relevant to the provided entry details.  
        If a habit is relevant, assign **1-5 points** based on how strongly the entry indicates improvement or engagement with that habit.

        Return Format (STRICT):
        You must return **ONLY** a JSON array of objects.  
        Each object MUST follow this exact structure:

        [
            {
                "id": HABIT_ID,
                "points": POINT_VALUE
            },
            ...
        ]

        Rules:
        - `id` must be an integer representing a habit's id.
        - `points` must be an integer between 1 and 5.
        - If NO habits match, return an empty JSON array: `[]`.
        - ABSOLUTELY NO explanations, no summaries, no text, no markdown, no comments — ONLY pure JSON.
        - Do NOT invent habits. Choose only from the provided habits list.
        - Do NOT exceed 5 habits in the response.
        - Do NOT exceed 5 points per habit.
        - All returned habit ids must exist in the provided habits list.

        Inputs:
        --------------------------------------------
        Entry Details:
        $parsedEnryDetails

        --------------------------------------------
        Habits:
        $parsedHabits
        --------------------------------------------

        Analyze the entry details and determine which habits appear related.  
        Return only a valid JSON array as specified.
        EOD;

        $response = requestOpenAi($instruction);
        $valid = UpdateHabitsAiService::validateHabitOutput($response , $habits);
        if(!$valid["valid"]){
            logMessage("ERROR UPDATING HABITS | " . $valid["error"]);
            throw new Exception("Failed to update habits : " . $valid["error"]);
        }else{
            return $valid["content"];
        }
    }
}