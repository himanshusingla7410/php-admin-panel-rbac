<?php


function dd($item)
{

    echo "<pre>";
    var_dump($item);
    echo "</pre>";

    die();
};


function view($path, $attributes = [])
{
    try {
        $basePath =__DIR__. '/../resources/views';

        extract($attributes);

        require($basePath . $path);
    } catch (Exception $e) {
        echo "
        <div class='text-2xl font-bold'>
        <h3>Error: {$e->getMessage()}</h3>
        </div>
        ";
    }
}

function loadController($path, $attributes = [])
{

    extract($attributes);
    require($path);
}

function abort($redirect = '/dashboard', $status = 404)
{

    view(__DIR__."/../errors/$status.view.php", ['redirect' => $redirect]);
    die();
}

function redirect($route)
{
    header("location: $route");
    exit();
}

function alertSucess($message = [])
{

    extract($message);

    include(__DIR__.'/../resources/views/partials/successAlert.php');
}


function alertFailed($message = [])
{
    extract($message);
    include(__DIR__.'/../resources/views/partials/failureAlert.php');
}

function addSelectDropdown(array $params = [])
{

    extract($params);
    include(__DIR__.'/../resources/views/partials/baseFilterCont.php');
}

function addTable(array $tables = [])
{
    extract($tables);
    include(__DIR__.'/../resources/views/baseTable.view.php');
}
