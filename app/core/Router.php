<?php

class Router
{
    private $routes = [];

    public function get($path, array $handler)
    {
        $this->add('GET', $path, $handler);
    }

    public function post($path, array $handler)
    {
        $this->add('POST', $path, $handler);
    }

    private function add($method, $path, array $handler)
    {
        $this->routes[$method][$path] = $handler;
    }

    public function dispatch($method, $path)
    {
        $handler = isset($this->routes[$method][$path])
            ? $this->routes[$method][$path]
            : null;

        if ($handler === null) {
            http_response_code(404);
            render('errors/404', ['title' => 'Không tìm thấy trang']);
            return;
        }

        list($controller, $action) = $handler;
        call_user_func([new $controller(), $action]);
    }
}