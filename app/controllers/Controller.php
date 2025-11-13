<?php

namespace App\Controllers;

class Controller
{
    public static function segment($part)
    {
        $url_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $segments =  explode('/', trim($url_path));
        
        if(array_key_exists($part, $segments))
        {
            return $segments[$part];
        }

        return null;
    }
    
    public static function role()
    {
        $role = self::segment(1);

        if($role !== 'admin' && $role !== 'parents')
        {
            $role = '';
        }

        return $role;
    }
    
    public static function page($key = 2)
    {
        return self::segment($key);
    }
}
