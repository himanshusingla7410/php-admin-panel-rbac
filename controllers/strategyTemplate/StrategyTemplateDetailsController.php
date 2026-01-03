<?php
require(__DIR__ . '/../../app/Service/TableService.php');
require(__DIR__ . '/../../app/table/StrategyTemplateDetailsTable.php');

$builder = new QueryBuilder('strategy_templates', 'st');


$strategyData = $builder->select('strategy_templates', 'st')
    ->where('id', '=', $parts[2])
    ->get();
    
if(!$strategyData){
    abort();
}

$strategies = $builder->select('strategy', 's', 'id, subscriber_name, deployment_date, deployment_type, status,subscriber_id,strategy_template_id')
    ->where('strategy_template_id', '=', $parts[2])
    ->limit(20)
    ->getAll();



$service = new TableService(new StrategyTemplateDetailsTable($strategies));
$tables = $service->get();



view('/strategyTemplate/show.view.php', [
    'strategyData' => $strategyData,
    'tables' => $tables
]);
