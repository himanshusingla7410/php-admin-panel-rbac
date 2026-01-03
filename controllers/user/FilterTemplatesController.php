<?php

$builder = new QueryBuilder('strategy_templates', 'st');


$query = $builder->select('strategy_templates','st')
                ->where('user_id','=',$_GET['id'])
                ->getQuery();


if ($_GET['type'] !== 'All') {
    $type = lcfirst($_GET['type']) === 'algo' ? 'no' : 'yes';
    $query .= $builder->andWhere('stock_bag','=',$type)
                    ->getQuery();
}

if ($_GET['status'] !== 'All') {
    $query .= $builder->andWhere('status','=',$_GET['status'])
                    ->getQuery();
};


$data = $builder->getAll();
$columns = ['id','name','is_public','run_every','run_frequency','api_controlled','status','on_marketplace','exchanges'];



view('/partials/filterBaseTable.php', ['data' => $data, 'columns' => $columns]);
