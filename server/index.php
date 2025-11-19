<?php
require_once __DIR__ . "/routes/apis.php";
require_once __DIR__ . "/logs/logMessage.php";
require_once __DIR__ . "/services/responseService.php";

// code's state = ["bugs" => 90%];

// create user login / signup -- done -- not debugged -- done
// users should immediate feedback when they submit their entry (summary for the day) -- done -- not debugged -- done
// create weekly & monthly ai summeries -- weekly is done - not debugged -- done
// create nutirtion coach -- need to implement the fe to understand how this'll work -- done
// users should be able to edit the ai's response -- done

// users should have the ability to review previous entries and edit/delete it -- done
// users can tick fields instead or in addition to free text, better for our ai but adds more complexity for us -- we need to implement the fe to finish this -- no done
// habits are waht the user choses to track : sleep , fitness , water. we check user's prevoius logs and advice them based on them -- done
// habits can be activated/deactivated//added/removed/renamed/ & user can set targets which we need to track as well -- done

// admin pannel integration -- fe to finish this -- not done
// admins manage other users , users manage thier habits & own profiles
// admins can deactivate/activate user accounts or delete their data all together

// we need to rethink the way we deliver weekly summaries
// everytime a user registers a log, we add the log and its details then update the habits
// now we must also update the weekly summary, add an update weekly summary, based on the current date we know
// what weekly summary to update, this opens the door to weekly comparisons

// Testing :
// signup -- working
// login -- working 
// index -- working
// profile -- almost -- add statystical analysis
// habits -- working
// userLogs -- almost
// nutritionistCouch -- working
// adminPanel -- working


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




