<?php

use App\Controllers\Controller;

function isActive($uri)
{
    if(Controller::role() === '')
    {
        if($uri === Controller::page(1))
        {
            return true;
        }
    }

    return false;
}