<?php

namespace App\Controllers;

use App\Models\AdminLoginModel;
use ReflectionMethod;
use Exception;

function view(string $file, array $arg = []): void
{
    $role = Controller::role();

    if ($role !== 'admin' && $role !== 'parents') {
        $role = 'guest';
        $arg['user'] = null;
    } else {
        $modelClass = "App\\Models\\" . ucfirst($role) . "LoginModel";
        if (class_exists($modelClass)) {
            $model = new $modelClass;
            $arg['user'] = $model->user();
        } else {
            $arg['user'] = null;
        }
    }
    
    extract($arg);
    
    $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
    $caller = $trace[1] ?? [];
    $class = $caller['class'] ?? null;
    $method = $caller['function'] ?? null;

    $title = ($class && $method) ? getMethodTitle(new $class, $method) : null;

    $root = dirname(__DIR__, 2) . "/resources/views/{$role}/";
    $path = $root . str_replace(".", "/", $file);
    $filename = $path . ".php";

    if (file_exists($filename)) {

        require_once $filename;
        exit;
    }

    $fallback404 = dirname(__DIR__, 2) . "/resources/views/errors/404.php";
    if (file_exists($fallback404)) {
        require_once $fallback404;
    } else {
        throw new Exception("View not found: {$filename}");
    }
}

function getMethodTitle(object $class, string $method): ?string
{
    $reflection = new ReflectionMethod($class, $method);
    $attributes = $reflection->getAttributes(Title::class);

    if (!empty($attributes)) {
        $instance = $attributes[0]->newInstance();
        return $instance->title;
    }

    return null;
}

function partials(string $file): void
{
    $root = dirname(__DIR__, 2) . "/resources/views/";
    $path = $root . str_replace(".", "/", $file);
    $filename = $path . ".php";

    if (file_exists($filename)) {
        require_once $filename;
        return;
    }

    throw new Exception("Partial not found: {$filename}");
}
