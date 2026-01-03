<?php

require(__DIR__.'/../../app/Service/TableService.php');
require(__DIR__.'/../../app/table/SubscriptionTable.php');
$builder = new QueryBuilder('subscriptions', 's');


$data = $builder->select('subscriptions', 's')
    ->where('user_id', '=', $parts[2])
    ->andWhere('type', '=', 'tt subscription')
    ->getAll();


$strategySubscriptions = $builder->select('subscriptions', 's', 'COUNT(*) as count')
    ->where('user_id', '=', $parts[2])
    ->andWhere('type', '=', 'strategy subscription')
    ->get();


$count = [
    'TT Subscriptions' => count($data),
    'Strategy Subscriptions' => intval($strategySubscriptions['count'])
];


$service = new TableService( new SubscriptionTable($data) );
$tables = $service->get();

view('/user/subscriptions.view.php', [
    'count' => $count,
    'tables' => $tables,
    
]);
