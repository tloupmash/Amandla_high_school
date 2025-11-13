<?php

use function App\Controllers\partials;

spl_autoload_register(function($className){

    $class = $className . ".php";

    if(file_exists($class))
    {
        require_once dirname(__DIR__, 2) . '/app/helpers/View.php';
        require_once dirname(__DIR__, 2) . '/app/helpers/CSS.php';
        
        require_once $class;
    }
});