<?php

$router = new Router();
// user
$router->patch('/user/update', 'controllers/user/UpdateController.php',$middleware='auth');
$router->get('/user/create', 'controllers/user/add.php',$middleware='auth');
$router->post('/user/create', 'controllers/user/create.php',$middleware='auth');
$router->delete('/user/delete', 'controllers/user/destroy.php',$middleware='auth');
$router->get('/user/registeration', 'controllers/user/register.php');
$router->post('/user/registeration/store', 'controllers/user/store.php');

//admin dashboard
$router->get('/admin-dashboard', 'controllers/admin/index.php',$middleware='auth');
$router->patch('/admin-dashboard/role/update', 'controllers/admin/update.php',$middleware='auth');
$router->post('/admin-dashboard/add-moderator', 'controllers/admin/store.php',$middleware='auth');
$router->post('/admin-dashboard/add-user', 'controllers/admin/add.php',$middleware='auth');
$router->patch('/admin-dashboard/edit-permissions', 'controllers/admin/edit.php',$middleware='auth');
$router->delete('/admin-dashboard/delete', 'controllers/admin/destroy.php',$middleware='auth');

// search
$router->get('/dashboard', 'controllers/dashboard.php',$middleware='auth');
$router->get('/user/index', 'controllers/user/UserController.php',$middleware='auth');
$router->get('/strategy/index', 'controllers/strategy/StrategyController.php',$middleware='auth');
$router->get('/strategyTemplate/index', 'controllers/strategyTemplate/StrategyTemplateController.php',$middleware='auth');
$router->get('/backtest/index', 'controllers/backtest/BacktestController.php',$middleware='auth');
$router->get('/invoice/index', 'controllers/invoice/InvoiceController.php',$middleware='auth');
$router->get('/notes/create', 'controllers/notes/NotesController.php',$middleware='auth');
$router->get('/user/filter/subscriptions', 'controllers/user/FilterSubscriptionsController.php');
$router->get('/user/filter/templates', 'controllers/user/FilterTemplatesController.php');
$router->get('/user/filter/deployments', 'controllers/user/FilterDeploymentsController.php');
$router->get('/user/filter/invoices', 'controllers/user/FilterInvoicesController.php');

$router->get('/user/slug','controllers/user/UserDetailsController.php',$middleware='auth');
$router->get('/strategy/slug','controllers/strategy/StrategyDetailsController.php',$middleware='auth');
$router->get('/strategyTemplate/slug','controllers/strategyTemplate/StrategyTemplateDetailsController.php',$middleware='auth');
$router->get('/backtest/slug','controllers/backtest/BacktestDetailsController.php',$middleware='auth');

// login/logout
$router->get('/','controllers/login.php');
$router->get('/logout','controllers/session/destroy.php',$middleware='auth');
$router->post('/','controllers/session/create.php');

// input search
$router->get('/search','controllers/search.php');
$router->get('/search-data','controllers/searchData.php');


$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
$method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];


$router->routeToController($uri,$method);