<?php

$builder = new QueryBuilder('invoices', 'i');


$query = $builder->select('invoices', 'i')
    ->where('user_id', '=', $_GET['id'])
    ->getQuery();


if ($_GET['type'] !== 'All') {
    $query .= $builder->andWhere('type', '=', strtolower($_GET['type']))
        ->getQuery();
}

if ($_GET['status'] !== 'All') {
    $query .= $builder->andWhere('status', '=', strtolower($_GET['status']))
        ->getQuery();
};


$data = $builder->getAll();
$columns = ['id','invoice_for','issued_by','heading','particulars','date','amount','payment_id','subscription_id','status','refund'];

view('/partials/filterBaseTable.php', ['data' => $data, 'columns' => $columns]);
