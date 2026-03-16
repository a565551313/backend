<?php

class Router
{
    private $routes = [];

    public function get($path, $handler)
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post($path, $handler)
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch($method, $path)
    {
        $handler = isset($this->routes[$method][$path]) ? $this->routes[$method][$path] : null;

        if ($handler === null) {
            header("HTTP/1.0 404 Not Found");
            echo json_encode(['error' => 'Not found']);
            return;
        }

        call_user_func($handler);
    }
}
