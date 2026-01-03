<?php

require(__DIR__.'/../../app/Service/TableService.php');
require(__DIR__.'/../../app/table/StrategyTemplateTable.php');

$builder = new QueryBuilder('strategy_templates', 'st');



$data = $builder->select('strategy_templates','st')
                ->where('user_id','=',$parts[2])
                ->getAll();



$count= $builder->select('strategy_templates','st','
            COUNT( CASE WHEN status = "active" THEN 1 END ) as active,
            COUNT( CASE WHEN status = "blocked" THEN 1 END ) as blocked,
            COUNT( CASE WHEN is_public = "public" THEN 1 END ) as private_link,
            COUNT( CASE WHEN is_public = "private" THEN 1 END ) as private,
            COUNT( CASE WHEN on_marketplace = "yes" THEN 1 END ) as marketplace,
            COUNT( CASE WHEN stock_bag = "yes" THEN 1 END ) as stock_bag')
            ->where('user_id','=',$parts[2])
            ->get();


$service = new TableService( new StrategyTemplateTable($data) );
$tables = $service->get();


view('/user/templates.view.php', [
    'count' => $count,
    'tables' => $tables,
 
]);
