<?php

namespace Core;

class Router
{
    public function handle($controller, $action)
    {
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            $controller->listar();
        }
    }
}
