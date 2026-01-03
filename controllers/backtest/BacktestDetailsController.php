<?php

require('core/QueryBuilder.php');
$builder = new QueryBuilder('backtest', 'b');


$tables = [
    [
        'data' => $builder->select('backtest', 'b', 'id,created_at,report_status,progress')
            ->where('id', '=', $parts[2])
            ->getAll(),
        'columns' => ['id', 'created_at', 'report_status', 'progress'],
        'theads' => ['ID', 'Deployed Time', 'Start Time', 'Status', 'Report']
    ],
];


view('/backtest/show.view.php', [
    'tables' => $tables
]);
