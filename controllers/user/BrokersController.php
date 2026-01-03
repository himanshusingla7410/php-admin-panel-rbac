<?php

require(__DIR__.'/../../app/Service/TableService.php');
require(__DIR__.'/../../app/table/BrokerTable.php');

$builder = new QueryBuilder('brokers', 'b');

$data = $builder->select('brokers','b','id,name,last_updated,token')
                ->where('user_id','=',$parts[2])
                ->getAll();

$service = new TableService( new BrokerTable($data) );
$tables = $service->get();


view('/user/brokers.view.php',['tables'=> $tables]);