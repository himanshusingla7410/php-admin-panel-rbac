<?php 

require('core/QueryBuilder.php');
$builder = new QueryBuilder('invoices', 'i');

$data= $builder->select('invoices','i','id,invoice_for,issued_by,heading,particulars,date,amount,status,refund,user_id')
                ->where('id','=',$_GET['id'])
                ->getAll();




view('/partials/dashboardTable.php', ['data' => $data]);

