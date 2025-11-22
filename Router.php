<?php


class Router {

    private $routes = [];

    public function add(string $route, callable $handler): void {
        $this->routes[$route] = $handler;
    }

    public function dispatch(string $defaultRoute): void {
        $_requestRoute = $_GET['accion'] ?? $defaultRoute;

        if (isset($this->routes[$_requestRoute])) {
            call_user_func($this->routes[$_requestRoute]);
       return; 
          
    } 
        
    //si no se encuentra la ruta, se puede manejar un error aqui
    http_response_code(404);
    echo "404 Not Found - La ruta '$_requestRoute' no existe.";
}   

    }

?>