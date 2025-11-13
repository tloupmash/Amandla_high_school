<?php

namespace Resources\Router;

use App\Controllers\Controller;
use Exception;

class Router
{
    private static array $routes = [];

    public static function get(string $uri, array $callback): void
    {
        self::$routes['GET'][$uri] = $callback;
    }

    public static function post(string $uri, array $callback): void
    {
        self::$routes['POST'][$uri] = $callback;
    }

    public static function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $arg = self::auth();

        if (!$arg['user']) {
            $role = Controller::role();

            if (
                $requestUri !== '/admin/login' &&
                $requestUri !== '/parents/login' &&
                $requestUri !== '/parents/register' &&
                $requestUri !== '/' &&
                $requestUri !== '/about-us' &&
                $requestUri !== '/contact-us'
            ) {
                header("Location: /{$role}/login");
            }
        }

        if (!isset(self::$routes[$method])) {
            self::abort(404);
        }

        foreach (self::$routes[$method] as $route => $callback) {
            $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([a-zA-Z0-9_-]+)', $route);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches);
                return self::run($callback, $matches);
            }
        }

        self::abort(404);
    }

    private static function run(array $callback, array $params = [])
    {
        $class = $callback[0];
        $method = $callback[1];

        if (!class_exists($class)) {
            throw new Exception("Class {$class} not found");
        }

        $controller = new $class;

        if (!method_exists($controller, $method)) {
            throw new Exception("Method {$method} not found in {$class}");
        }

        return call_user_func_array([$controller, $method], $params);
    }

    private static function abort(int $code): void
    {
        $arg = self::auth();

        if (!$arg['user']) {
            $role = Controller::role();

            $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

            if ($requestUri !== '/admin/login' && $requestUri !== '/parents/login' && $requestUri !== '/parents/register') {
                header("Location: /{$role}/login");
            }
        }

        extract($arg);

        http_response_code($code);
        require_once dirname(__DIR__) . '/views/' . Controller::role() . '/errors/' . $code . '.php';
        exit;
    }

    public static function auth()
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

        return $arg;
    }
}
