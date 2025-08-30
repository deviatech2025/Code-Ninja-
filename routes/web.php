<?php
// routes/web.php
    return [
        "/" => ["DashboardController", "index"],
        "/login" => ["AuthController", "index"],
        "/logout" => ["AuthController", "logout"],
        "/log" => ["AuthController", "login"],

        "/register"=>"register",
        //All gaz
        "/gaz/index"=>["AllGazController","index"],
        "/gaz/create" => ["AllGazController","create"],
        "/gaz/store" => ["AllGazController","store"],
        "/gaz/delete" => ["AllGazController","delete"],
        "/gaz/edit" => ["AllGazController","edit"],
        "/gaz/update" => ["AllGazController","update"],
        //Gaz
        "/gaz/stores"=>["GazController","store"],
        "/gaz/index_distributeur"=>["GazController","index"],
        "/gaz/update-quantities"=>["GazController","updateQuantities"],


        "/users/index" => ["UserController","index"],
        "/users/profil" => ["UserController","profil"],
        "/users/profil_user" => ["UserController","profil_user"],
        "/users/create" => ["UserController","create"],
        "/users/store" => ["UserController","store"],
        "/users/delete" => ["UserController","delete"],
        "/users/update" => ["UserController","update"],
        //Distributeur
        "/distributors/store" => ["DistributorController","store"],
        "/distributors/update" => ["DistributorController","update"],

    ];
?>