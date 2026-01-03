<?php

$builder = new QueryBuilder('strategy_templates', 'st');

$data = $builder->select('strategy_templates','st','id, name , created_by ,user_id')
                ->where('id','=',$_GET['id'])
                ->getAll();


view('/partials/dashboardTable.php', ['data' => $data]);
