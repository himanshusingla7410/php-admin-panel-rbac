<?php


class RouteHandler extends Router
{

    public function handle($uri)
    {
        $parts = explode('/', $uri);
        if (!empty($parts[3]) && $parts[1] === 'strategy' ) {
            require(__DIR__.'/../controllers/strategy/StrategyServerDetailsController.php');
            exit();
        } elseif (isset($_GET['type'])) {

            $type = isset($_GET['type']) ? str_replace(' ', '.', $_GET['type']) :  "";

            $type ? require(__DIR__.'/../controllers/user/' . ucfirst($type) . 'Controller.php') : require(__DIR__.'/../controllers/user/UserDetailsController.php');
            exit();
        } 
    }
}
