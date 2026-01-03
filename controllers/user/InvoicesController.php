<?php

$builder = new QueryBuilder('invoices', 'i');

$data= $builder->select('invoices','i')
                ->where('user_id','=',$parts[2])
                ->getAll();


$count = $builder->select('invoices','i','
            COUNT( CASE WHEN status = "paid" THEN 1 END ) as paid,
            COUNT( CASE WHEN status = "pending" THEN 1 END ) as pending')
            ->where('user_id','=',$parts[2])
            ->get();


$theads = ['Invoice No.', 'Invoice For', 'Issued By', 'Heading', 'Particulars', "Invoice Date", 'Invoice Amount', 'Payment ID', 'Subscription ID' ,'Status', 'Refund' ];
$columns = ['id','invoice_for','issued_by','heading','particulars','date','amount','payment_id','subscription_id','status','refund'];

$tables = [
    ['data' => $data, 'columns' => $columns, 'theads' => $theads ],
];



view('/user/invoices.view.php', [
    'count' => $count,
    'tables' => $tables,
    
]);
