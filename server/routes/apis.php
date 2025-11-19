<?php

$apis = [
    "entry" => ["controller" => "entryController" , "reqMethod" =>[
        "create" => "registerEntry",
        "weeklySummary" => "getWeeklySummary",
        "userLogs" => "getUserLogs",
        "deleteEntry" => "deleteUserEntry",
        "updateEntry" => "updateUserEntry"
    ]],
    "user" => [ "controller" => "userController" , "reqMethod" => [
        "register" => "registerUser",
        "login" => "login",
        "editLog" => "editLog",
        "deleteLog" => "deleteLog",
        "activate" => "activateUserAccount",
        "toggle" => "toggleUserAccount",
        "getAllUsers" => "getAllUsers",
        "delete" => "deleteUserAccount",
        "getReviewDetails" => "getReviewDetails",
        "updateReview" => "updateLogDetails"
    ]],
    "habit" => ["controller" => "habitController" , "reqMethod" =>[
        "getAddedHabits" => "getUserHabits",
        "getUnaddedHabits" => "getUnaddedHabits",
        "addHabits" => "addUserHabits",
        "toggleDeactivate" => "deactivateHabit",
        "toggleActivate" => "activateHabit",
        "deleteHabit" => "deleteHabit"
    ]],
    "nutrition" => ["controller" => "nutritionCoachController" , "reqMethod" =>[
        "getAdvice" => "getNutritionistAdvice"
    ]]
];



