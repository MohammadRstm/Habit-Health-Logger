<?php

function validateEntryResponse($schema , $decodedContent){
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

    return true;
}