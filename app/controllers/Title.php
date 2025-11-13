<?php

namespace App\Controllers;

use App\Models\AdminLoginModel;
use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class Title
{
    public function __construct(public string $title) {}

    public function getTitle()
    {
        return $this->title;
    }
}