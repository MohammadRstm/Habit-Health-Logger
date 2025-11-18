<?php

require_once __DIR__ ."/openaiConnection.php";
require_once __DIR__ ."/../../utils/validateResponseStructure.php";
require_once __DIR__ ."/../../logs/logMessage.php";


class NutritionAiService{


    public static function validateNutritionAdviceResponse(string $responseJson){
        $decodedContent = validateResponseStructure($responseJson);


    
        $requiredKeys = ["analysis", "plan"];

        foreach ($requiredKeys as $key) {
            if (!array_key_exists($key, $decodedContent)) {
                return [
                    "valid" => false,
                    "error" => "Missing required key: '$key'"
                ];
            }

            if (!is_string($decodedContent[$key]) || trim($decodedContent[$key]) === "") {
                return [
                    "valid" => false,
                    "error" => "Key '$key' must be a non-empty string."
                ];
            }
        }

        return [
            "valid" => true,
            "error" => null,
            "content" => $decodedContent
        ];
}




    public static function getNutritionAdvice($weeklySummary , $mode , $goal){
        $parsedWeeklySummary = json_encode($weeklySummary);
        if(!$parsedWeeklySummary) throw new Exception("Weekly summary not parsable to json");

        $instruction = <<<EOD
        You are a professional nutritional coach AI. Your task is to analyze the user's previous week's health and lifestyle data and provide guidance to help them achieve their fitness or wellness goal.

        Below is the user's last week's data in JSON format. It includes metrics such as:
        - daily calories
        - number of meals
        - exercises performed
        - steps
        - sleep duration
        - hydration
        - and other tracked habits

        Weekly Summary Data:
        $parsedWeeklySummary

        User Goal:
        $goal    (possible: loseWeight, gainWeight, beacomeLean, gainMuscles, healthy)

        Plan Difficulty Mode:
        $mode    (possible: easy, medium, hard)

        ---

        ### Your Tasks

        1. **Analysis**
        - Carefully analyze the weekly data.
        - Identify patterns, strengths, weaknesses, and potential risks.
        - Explain how the user's current behavior aligns or conflicts with the goal.
        - Provide a clear, constructive summary of their situation.

        2. **Plan**
        - Provide a structured, actionable plan for the next week.
        - Adapt the strictness of the plan based on the selected mode:
            - **easy** → lenient, gentle improvements
            - **medium** → balanced and realistic routine
            - **hard** → strict, fast-progress routine
        - The plan should include:
            - recommended calorie targets
            - meal frequency and guidelines
            - exercise routine (type, frequency, intensity)
            - hydration and sleep recommendations
            - daily habits the user should add or change

        ---

        ### Required Output Format

        You must return **only** a JSON object in the following structure:

        {
        "analysis": "Your detailed analysis here...",
        "plan": "Your detailed plan here..."
        }
        IMPORTANT:
        The 'plan' & 'analysis field must ALWAYS be a single string, not an object, not an array You can create bullet  points (s.a : 1. Eat less sugary foods. 2. Do more exercies ...).

        Do not include any extra text outside the JSON.
        EOD;


        $response = requestOpenAi($instruction);
        logMessage("RAW RESPONSE |" .print_r($response , true));
        $valid = self::validateNutritionAdviceResponse($response);
        if(!$valid["valid"]){
            logMessage("ERROR GETTING ADVICE | " . $valid["error"]);
            throw new Exception("Failed to get nutrition advice : " . $valid["error"]);
        }else{
            return $valid["content"];
        }

    }

}