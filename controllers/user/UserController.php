<?php

$builder = new QueryBuilder('users', 'u');


if (Validate::email($_GET['id'])) {

    $data = $builder->select('users', 'u', 'id,name,email,mobile_number')
        ->where('email', '=', $_GET['id'])
        ->getAll();
} else {

    $data = $builder->select('users', 'u', 'id,name,email,mobile_number')
        ->where('id', '=', $_GET['id'])
        ->getAll();
}

view('/partials/dashboardTable.php', ['data' => $data]);
