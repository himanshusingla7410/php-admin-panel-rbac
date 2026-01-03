<?php

$builder = new QueryBuilder('users', 'u');


if (strlen($_GET['str']) <= 0 ) {
    $data = [];
} else {

    $data =$builder->select('users', 'u', 'id,name')
        ->orderBy('id','DESC')
        ->getAll();
}

echo json_encode($data);
