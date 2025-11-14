<?php

class ResponseService{

    private static function sendHeaders() {
        // CORS 
        header("Access-Control-Allow-Origin: *"); 
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

        // JSON
        header("Content-Type: application/json; charset=UTF-8");
    }


    private static function prepareResponse($code , $payload, $status){

        static::sendHeaders();

        http_response_code($code);
        $parsedPayload = json_encode($payload);

        if(!$parsedPayload){
            return ["error" => ["message" => "Payload not not JSON encodable"]];
        }

        if($status === "error"){
            return ["error" => $parsedPayload];
        }

        return ["data" => $parsedPayload];
    }
    public static function errorResponse($payload = ["message" => "Server error"], $code = 500){
        return json_encode(static::prepareResponse($code , $payload, "error"));
    }
    public static function okResponse($payload = ["message" => "Operation successful"] ,$code = 200){
        return json_encode(static::prepareResponse($code , $payload, "success"));
    }
}

?>