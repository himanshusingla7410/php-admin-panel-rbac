<?php

view("/partials/header.php");
view("/partials/nav.php");
view("/partials/layout.php");
view("/partials/secondaryNav.php");


$filters = [
    [
        'title' => 'Status',
        'options' => ['All'=>'All', 'Active'=>'Active', 'Paused'=>'Paused', 'Exited'=>'Exited', 'Archived'=>'Archived']
    ],
    [
        'title' => 'Execution',
        'options' => ['All'=>'All', 'Paper Trade'=>'Paper Trade', 'Live Offline'=>'Live Offline', 'One Click'=>'One Click', 'Live Auto'=>'Live Auto']
    ],
    [
        'title' => 'Type',
        'options' => ['All'=>'All', 'Algo'=>'Algo', 'Stock Bag'=>'Stock Bag']
    ],

]

?>


<!-- templates  summary -->
<?php include(__DIR__.'/../../views/partials/baseSummaryCont.php') ?>


<!-- templates filters container  -->
<?php include(__DIR__.'/../../views/partials/baseFilterCont.php') ?>


<!-- templates data table -->

<?php include(__DIR__.'/../../views/baseTable.view.php') ?>







<script src="/js/subscriptions.js"></script>








<?php
view("/partials/footer.php");
?>