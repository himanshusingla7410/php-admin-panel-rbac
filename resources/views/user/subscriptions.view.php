<?php

view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");
view("/partials/secondaryNav.php");


$filters = [
    [
        'title' => 'Type',
        'options' => ['TT Subscription'=>'TT Subscription', 'Strategy Subscription'=>'Strategy Subscription']
    ],
    [
        'title' => 'Status',
        'options' => ['All'=>'All', 'Active'=>'Active', 'Cancelled'=>'Cancelled', 'Expired'=>'Expired', 'Pending'=>'Pending', 'Refunded'=>'Refunded']
    ],

]

?>


<!-- subscriptions  summary -->
<?php include(__DIR__.'/../../views/partials/baseSummaryCont.php') ?>


<!-- subscriptions filters container  -->
<?php include(__DIR__.'/../../views/partials/baseFilterCont.php') ?>


<!-- subscriptions data table -->
<?php include(__DIR__.'/../../views/baseTable.view.php') ?>







<script src="/js/subscriptions.js"></script>








<?php
view("/partials/footer.php");
?>