<?php

$builder = new QueryBuilder('subscriptions', 's');

$query= $builder->select('subscriptions','s')
                ->where('user_id','=',$_GET['id'])
                ->andWhere('type','=',strtolower($_GET['type']))
                ->getQuery();


if ($_GET['status'] !== 'All') {
    $query .= $builder->andWhere('status', '=', strtolower($_GET['status']))
        ->getQuery();
};

$data = $builder->getAll();
$columns = ['id','type','name','date','end_date','invoice','status','coupon'];



view('/partials/filterBaseTable.php',['data'=>$data, 'columns' => $columns]);
