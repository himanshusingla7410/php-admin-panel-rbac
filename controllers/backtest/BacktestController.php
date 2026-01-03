<?php 

require('core/QueryBuilder.php');
$builder = new QueryBuilder('backtest', 'b');

$data= $builder->select('backtest','b','id,subscriber_id,created_at')
                ->where('id','=',$_GET['id'])
                ->getAll();



view('/partials/dashboardTable.php', ['data' => $data]);
