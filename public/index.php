<?php

require(__DIR__."/../core/functions.php");

session_start();

spl_autoload_register(function ($class) {
    
    $path = __DIR__ . "/../core/{$class}.php";
    
    if (file_exists($path)) {
        require_once $path;
    }
});

require(__DIR__."/../core/routes.php");

Session::unflash();



