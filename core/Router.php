<?php

class Router
{

    protected $routes = [];

    public function add($uri, $controller, $method, $middleware)
    {
        $this->routes[] = [
            'uri' => $uri,
            'controller' => $controller,
            'method' => $method,
            'middleware' => $middleware
        ];
    }

    public function get($uri, $controller, $middleware = null)
    {
        $this->add($uri, $controller, 'GET', $middleware);
    }

    public function post($uri, $controller, $middleware = null)
    {
        $this->add($uri, $controller, 'POST', $middleware);
    }

    public function patch($uri, $controller, $middleware = null)
    {
        $this->add($uri, $controller, 'PATCH', $middleware);
    }

    public function delete($uri, $controller, $middleware = null)
    {
        $this->add($uri, $controller, 'DELETE', $middleware);
    }

    public function setSlug($uri)
    {
        foreach ($this->routes as &$route) {
            $parts = explode('/', $route['uri']);
            $uriParts = explode('/', $uri)[1];

            if ($parts[1] === $uriParts && ($parts[2] ?? '') === 'slug') {
                $route['uri'] = $uri;
            }
        }
    }



    public function routeToController($uri, $method)
    {
        $this->setSlug($uri);

        foreach ($this->routes as $route) {

            if ($route['uri'] === $uri && strtoupper($method) == $route['method']) {
                if (isset($route['middleware'])) {
                    if (Middleware::handle($route['middleware'])) {
                        (new RouteHandler())->handle($uri);
                        $parts = explode('/', $uri);
                        require(__DIR__ . '/../'. $route['controller']);
                        return;
                    }
                    redirect('/');
                } else {

                    require(__DIR__ . '/../'. $route['controller']);
                    exit();
                }
            }
        }
    }
}





        // (new RouteHandler)->handle($uri, $route);
        // abort('/', 404);

        // //user details uri
        // if ($parts[1] === 'user') {



        //     $type = isset($_GET['type']) ? str_replace(' ', '.', $_GET['type']) :  "";

        //     $type ? require('controllers/user/' . ucfirst($type) . 'Controller.php') : require('controllers/user/UserDetailsController.php');
        //     return;
        // }

        // // strategy details uri
        // if ($parts[1] === 'strategy') {
        //     if (!empty($parts[3])) {
        //         require('controllers/strategy/StrategyServerDetailsController.php');
        //         exit();
        //     }
        //     require('controllers/strategy/StrategyDetailsController.php');
        //     return;
        // }

        // //strategy template details uri
        // if ($parts[1] === 'strategyTemplate') {

        //     require('controllers/strategyTemplate/StrategyTemplateDetailsController.php');
        //     return;
        // }

        // //backtest details uri
        // if ($parts[1] === 'backtest') {

        //     require('controllers/backtest/BacktestDetailsController.php');
        //     return;
        // }