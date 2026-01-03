<?php

$builder = new QueryBuilder('strategy', 's');


$query = $builder->select('strategy', 's','s.*')
    ->leftJoin('strategy_templates','st','s.strategy_template_id','=','st.id')
    ->where('s.subscriber_id', '=', $_GET['id'])
    ->getQuery();


if ($_GET['type'] !== 'All') {
    $type = strtolower($_GET['type']) === 'algo' ? 'no' : 'yes';
    $query .= $builder->andWhere('st.stock_bag','=',$type)
                    ->getQuery();
}


if ($_GET['status'] !== 'All') {
    $query .= $builder->andWhere('s.status', '=', strtolower($_GET['status']))
                    ->getQuery();
};

if ($_GET['deploymentType'] !== 'All') {
    $query .= $builder->andWhere('s.deployment_type', '=', strtolower($_GET['deploymentType']))
        ->getQuery();
};

$columns = ['id','strategy_template','broker','deployment_date','deployment_type','exchanges','status','positions','orders'];
$data = $builder->getAll();



view('/partials/filterBaseTable.php', ['data' => $data, 'columns' => $columns]);
