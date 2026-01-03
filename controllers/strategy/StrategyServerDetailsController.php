<?php

$builder = new QueryBuilder('notification_logs', 'nl');


$strategyData = $builder->select('strategy','s')
                ->where('id','=',$parts[2])
                ->get();

if(!$strategyData){
    abort();
}                
$logsData = $builder->select('notification_logs','nl')
                    ->where('strategy_id','=',$parts[2])
                    ->limit(10)
                    ->getAll();

$positionsData = $builder->select('positions','p')
                        ->where('strategy_id','=',$parts[2])
                        ->limit(10)
                        ->getAll();

$theads = ['ID','Date(Time)','Module','Category','Sub-category','Message'];
$columns = ['id','date','module','category','sub_category','message'];

$positionsTheads = ['ID','Date','Broker','Condition Type','Product','Exchange','Instrument','Quantity','Price','Amount'];
$positionsColumns = ['id','date','broker','condition_type','product','exchange','instrument','qty','price','amount'];

$runtimeTheads = ['ID','Run Counter','Name','Value','Created At'];
$runtimeColumns = ['id','run_counter','name','value','created_at'];

$data = [];

$tables = [
    ['title' => 'Notification Logs for this strategy: '. $parts[2], 'data' => $logsData, 'columns' => $columns, 'theads' => $theads ],
    ['title' => 'Positions for this strategy: '. $parts[2], 'data' => $positionsData, 'theads'=> $positionsTheads, 'columns' => $positionsColumns ],
    ['title' => 'Strategy Runtime: '. $parts[2], 'data' => $data, 'theads'=> $runtimeTheads, 'columns' => $runtimeColumns ]
];



view('/strategy/details.view.php',[
    'strategyData' => $strategyData,
    'tables' => $tables
]);