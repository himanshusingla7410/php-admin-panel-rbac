<?php

$builder = new QueryBuilder('strategy_templates', 'st');

$data = $builder->select('strategy','s','id,strategy_template,subscriber_id,broker,deployment_date,deployment_type,status,strategy_template_id')
                ->where('id','=',$_GET['id'])
                ->getAll();



view('/partials/dashboardTable.php', ['data' => $data]);
