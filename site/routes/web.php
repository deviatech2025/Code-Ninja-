<?php
    return [
        "/" => "acceuil",
        "/gaz" => ['AllGazController', 'index'],
        "/rechercher" => ['RechercherController', 'index'],
        "/search_gaz"=>['RechercherController','search'],
        "/gaz/bocom" => "bocom",
        "/gaz/tradex" => "tradex",
        "/gaz/gazCmr" => "gazCmr",
        "/gaz/total" => "total",
    ];
?>