<?php
require_once __DIR__ . "/routes/apis.php";
require_once __DIR__ . "/services/responseService.php";

// create user login / signup -- done 
// create weekly & monthly ai summiries
// create nutirtion coach

// ai should return a review to the user's text judging him/her
// should should have the ability to review previous entries and edit/delete it
//

// admin pannel integration 



$base_dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (strpos($request, $base_dir) === 0) {
    $request = substr($request, strlen($base_dir));
}

if ($request == '') {
    $request = '/';
}

$routSegments = explode('/' ,trim($request , '/'));
$request = $routSegments[0] ?? '';// get first segment 
$reqMethod = $routSegments[1] ?? '';// what method to call 
$params = array_slice($routSegments,2);// rout parameters in an array


if(!empty($request) && !empty($reqMethod)){
    if(isset($apis[$request])){
        $controller_name = $apis[$request]['controller'];
        $method = $apis[$request]['reqMethod'][$reqMethod];
        require_once "./controllers/". $controller_name .".php";
        if(method_exists($controller_name , $method)){
            $controller_name::$method(...$params);
        }else{
            echo ResponseService::errorResponse( ["message" => "Error: Method {$method} not found in {$controller_name}"]);
        }
    }else{
        echo ResponseService::errorResponse(["message" => "Route Not Found"], 404 );
    }
}
?>




