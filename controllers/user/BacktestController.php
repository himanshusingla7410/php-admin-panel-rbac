<?php

require(__DIR__.'/../../app/table/BacktestTable.php');
require(__DIR__.'/../../app/Service/TableService.php');

$builder = new QueryBuilder('backtest', 'b');


$data = $builder->select('backtest', 'b', 'id,created_at,template,report_status,progress,s_credit,w_credit')
    ->where('subscriber_id', '=', $parts[2])
    ->getAll();



$creditsData = $builder->select('backtest_credits', 'bc', 'SUM(subscribed) as subscribed , SUM(refund) as refund, SUM(used) as used')
    ->where('user_id', '=', $parts[2])
    ->get();


$creditsSummary = [
    'Subscribed' => $creditsData['subscribed'] ?? 0,
    'Refund' => $creditsData['refund'] ?? 0,
    'Used' => $creditsData['used'] ?? 0,
    'Balance' => intval($creditsData['subscribed']) - intval($creditsData['used']),
];



$service = new TableService(new BacktestTable($data));
$tables = $service->get();

view('/user/backtest.view.php', [
    'tables' => $tables,
    'creditsSummary' => $creditsSummary,
]);
