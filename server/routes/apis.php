<?php

$apis = [
    "entry" => ["controller" => "entryController" , "reqMethod" =>[
        "create" => "registerEntry",
        "weeklySummary" => "getWeeklySummary",
    ]],
    "user" => [ "controller" => "userController" , "reqMethod" => [
        "register" => "registerUser",
        "login" => "login",
        "editLog" => "editLog",
        "deleteLog" => "deleteLog"
    ]],
    "habit" => ["controller" => "habitController" , "reqMethod" =>[
        "getUserHabits" => "getUserHabits"
    ]]
];



