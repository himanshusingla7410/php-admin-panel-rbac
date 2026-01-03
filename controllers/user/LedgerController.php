<?php



$theads = ['Ledger ID', 'Transaction', 'Ref Num', 'Date', 'Amount', "Status"];
$columns = ['id','transaction','ref','date','amount','status'];
$data=[];
$tables = [
    ['data' => $data, 'columns' => $columns, 'theads' => $theads ],
];



view('/user/ledger.view.php', [
    'count' => ['INR Balance'=>0, 'USD Balance'=>0],
    'tables' => $tables,
    
]);
