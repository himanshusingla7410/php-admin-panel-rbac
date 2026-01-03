<?php
require(__DIR__ . '/../../app/Service/TableService.php');
require(__DIR__ . '/../../app/table/DeploymentsTable.php');

$builder = new QueryBuilder('strategy', 's');

$data = $builder->select('strategy', 's', 's.*, st.stock_bag')
    ->leftJoin('strategy_templates', 'st', 'st.id', '=', 's.strategy_template_id')
    ->where('subscriber_id', '=', $parts[2])
    ->getAll();


$count = $builder->select(
    'strategy',
    's',
    'COUNT( CASE WHEN s.status = "active" THEN 1 END ) as active,
            COUNT( CASE WHEN s.status = "blocked" THEN 1 END ) as blocked,
            COUNT( CASE WHEN s.status = "archived" THEN 1 END ) as archived,
            COUNT( CASE WHEN st.stock_bag = "yes" THEN 1 END ) as stock_Bag'
)
    ->leftJoin('strategy_templates', 'st', 'st.id', '=', 's.strategy_template_id ')
    ->where('s.subscriber_id', '=', $parts[2])
    ->get();




$service = new TableService(new DeploymentsTable($data));
$tables = $service->get();

view('/user/deployments.view.php', [
    'count' => $count,
    'tables' => $tables,

]);
