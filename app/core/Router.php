<?php


$routes =[
    '/'=>[
        'controller'=>'gestionController',
        'action'=>'affiche'

    ],

     '/'=>[
        'controller'=>'gestionController',
        'action'=>'affiche'

    ]
    

];

    $uri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
    $route=$routes[$uri]??$routes['/'];
// var_dump($uri);


    $controller=$route['controller'];
    $action=$route['action'];
    if(file_exists(dirname(__DIR__)."/controller/$controller.php")){
        // var_dump(file_exists((__DIR__)."/".$controller.".php"));
        // die;
        require_once(dirname(__DIR__)."/controller/$controller.php");

        if(function_exists($action)){
            $action();
        }
    }
    else{
        http_response_code(404);
        echo "Page not found";
    }
    
